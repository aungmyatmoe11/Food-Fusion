<?php

namespace App\Http\Controllers;

use App\Http\Resources\Product\ProductVariantResource;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\VariantOption;
use App\Models\VariantType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductVariantController extends Controller
{
    // public function index(Request $request, Product $product = null)
    // {
    //     $query = ProductVariant::with(['product', 'variantOptions.variantType']);

    //     if ($product) {
    //         $query->byProduct($product->id);
    //     }

    //     if ($request->has('product_id')) {
    //         $query->byProduct($request->product_id);
    //     }

    //     $variants = $query->orderBy('created_at', 'desc')->get();

    //     return response()->json(ProductVariantResource::collection($variants));
    // }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sku' => 'nullable|string|max:255|unique:product_variants',
            'name' => 'nullable|string|max:255',
            'status' => 'required|string',
            'original_price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'integer|min:0',
            'description' => 'nullable|string',
            'variant_options' => 'array',
            'variant_options.*' => 'exists:variant_options,id',
        ]);

        return DB::transaction(function () use ($validated) {
            $variantOptions = $validated['variant_options'] ?? [];
            unset($validated['variant_options']);

            // Generate SKU if not provided
            if (empty($validated['sku'])) {
                $product = Product::find($validated['product_id']);
                $validated['sku'] = ProductVariant::generateSku($product);
            }

            $variant = ProductVariant::create($validated);

            // Attach variant options
            if (!empty($variantOptions)) {
                $validOptions = VariantOption::whereIn('id', $variantOptions)->pluck('id');
                $variant->variantOptions()->attach($validOptions);
                $variant->updateVariantName();
            }

            return response()->json(new ProductVariantResource($variant->load('variantOptions.variantType')), 201);
        });
    }

    public function show(ProductVariant $productVariant)
    {
        $productVariant->load(['product', 'variantOptions.variantType', 'uploads']);

        return response()->json(new ProductVariantResource($productVariant));
    }

    public function update(Request $request, ProductVariant $productVariant)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sku' => 'nullable|string|max:255|unique:product_variants,sku,' . $productVariant->id,
            'name' => 'nullable|string|max:255',
            'status' => 'required|string',
            'original_price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'integer|min:0',
            'description' => 'nullable|string',
            'variant_options' => 'array',
            'variant_options.*' => 'exists:variant_options,id',
        ]);

        return DB::transaction(function () use ($validated, $productVariant) {
            $variantOptions = $validated['variant_options'] ?? [];
            unset($validated['variant_options']);

            $productVariant->update($validated);

            // Update variant options
            if (array_key_exists('variant_options', $validated) || !empty($variantOptions)) {
                $validOptions = VariantOption::whereIn('id', $variantOptions)->pluck('id');
                $productVariant->variantOptions()->sync($validOptions);
                $productVariant->updateVariantName();
            }

            return response()->json(new ProductVariantResource($productVariant->load('variantOptions.variantType')));
        });
    }

    public function destroy(ProductVariant $productVariant)
    {
        $productVariant->delete();

        return response()->json(['message' => 'Product variant deleted successfully']);
    }

    // Bulk operations
    public function bulkUpdate(Request $request, Product $product)
    {
        $validated = $request->validate([
            'variants' => 'required|array',
            'variants.*.id' => 'nullable|exists:product_variants,id',
            'variants.*.sku' => 'nullable|string|max:255',
            'variants.*.name' => 'nullable|string|max:255',
            'variants.*.status' => 'required|string',
            'variants.*.original_price' => 'nullable|numeric|min:0',
            'variants.*.sale_price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'integer|min:0',
            'variants.*.description' => 'nullable|string',
            'variants.*.variant_options' => 'array',
            'variants.*.variant_options.*' => 'exists:variant_options,id',
        ]);

        return DB::transaction(function () use ($validated, $product) {
            $variantIds = collect($validated['variants'])->pluck('id')->filter();

            // Delete variants not in the request
            $product->variants()->whereNotIn('id', $variantIds)->delete();

            $updatedVariants = [];

            foreach ($validated['variants'] as $variantData) {
                $variantOptions = $variantData['variant_options'] ?? [];
                unset($variantData['variant_options']);

                if (isset($variantData['id'])) {
                    // Update existing variant
                    $variant = $product->variants()->find($variantData['id']);
                    if ($variant) {
                        $variant->update($variantData);

                        // Update variant options
                        $validOptions = VariantOption::whereIn('id', $variantOptions)->pluck('id');
                        $variant->variantOptions()->sync($validOptions);
                        $variant->updateVariantName();

                        $updatedVariants[] = $variant;
                    }
                } else {
                    // Create new variant
                    $variantData['product_id'] = $product->id;

                    if (empty($variantData['sku'])) {
                        $variantData['sku'] = ProductVariant::generateSku($product);
                    }

                    $variant = ProductVariant::create($variantData);

                    if (!empty($variantOptions)) {
                        $validOptions = VariantOption::whereIn('id', $variantOptions)->pluck('id');
                        $variant->variantOptions()->attach($validOptions);
                        $variant->updateVariantName();
                    }

                    $updatedVariants[] = $variant;
                }
            }

            return response()->json([
                'message' => 'Product variants updated successfully',
                'variants' => ProductVariantResource::collection(collect($updatedVariants))
            ]);
        });
    }

    // Get available variant combinations for a product
    public function getAvailableCombinations(Product $product)
    {
        $variantTypes = $product->category->variantTypes ?? collect();

        // For now, return all active variant types with their options
        // You can enhance this to filter based on product-specific settings
        $availableVariantTypes = VariantType::active()
            ->with('activeVariantOptions')
            ->ordered()
            ->get();

        return response()->json($availableVariantTypes);
    }
}