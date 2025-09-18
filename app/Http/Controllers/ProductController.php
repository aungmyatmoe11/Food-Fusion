<?php

namespace App\Http\Controllers;

use App\Enums\StatusType;
use App\Http\Repositories\ProductRepository;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\BlankResource;
use App\Http\Resources\Product\ProductDetailResource;
use App\Http\Resources\Product\ProductListResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\VariantType;
use App\Http\Resources\Product\VariantTypeResource;
use App\Services\ProductService;

class ProductController extends Controller
{

    public function __construct(
        protected ProductService $productService,
        protected ProductRepository $productRepo
    ) {}

    public function index(Request $request)
    {
        // Get all products (both normal and variant) from ProductRepository
        $products = $this->productRepo->getAllProducts($request);
        $categoriesTree = Category::getTree();

        return inertia('Products/Index', [
            'products' => ProductListResource::collection($products),
            'categoriesTree' => BlankResource::collection($categoriesTree),
        ]);
    }

    public function create(Request $request)
    {
        $categoriesTree = Category::getTree();
        $variantTypes = VariantType::active()
            ->with('variantOptions')
            ->ordered()
            ->get();

        // Check if creating variant product
        $isVariant = $request->get('variant', false);

        return inertia('Products/Create', [
            'categoriesTree' =>
            BlankResource::collection($categoriesTree),
            'variantTypes' => VariantTypeResource::collection($variantTypes),
            'isVariant' => $isVariant,
        ]);
    }

    public function store(CreateProductRequest $request)
    {
        $this->productRepo->createProduct(
            $request->merge(['is_have_variants' => false])
        );

        return redirect()->route('admin.products.index');
    }

    public function show(Product $product)
    {
        $product->load([
            'category:id,name',
            'uploads:id,file_name,file_path,type,file_type,uploadable_id',
            'variants.variantOptions.variantType',
        ]);

        return inertia('Products/Show', [
            'product' => new ProductDetailResource($product),
        ]);
    }

    public function edit(Product $product)
    {
        $categoriesTree = Category::getTree();
        $variantTypes = VariantType::active()
            ->with('variantOptions')
            ->ordered()
            ->get();

        // Load product with appropriate relationships based on type
        if ($product->is_have_variants) {
            $product = $product->load([
                'category',
                'uploads',
                'variants.variantOptions.variantType',
                'variants.uploads',
            ]);
        } else {
            $product = $product->load(['category', 'uploads']);
        }

        return inertia('Products/Edit', [
            'product' => new ProductDetailResource($product),
            'categoriesTree' => BlankResource::collection($categoriesTree),
            'variantTypes' =>  VariantTypeResource::collection($variantTypes),
            'isVariant' => $product->is_have_variants,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->productRepo->updateProduct($product, $request->merge(['is_have_variants' => false]));

        return redirect()->route('admin.products.index');
    }

    public function toggleActive(Request $request, Product $product)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $product->update([
            'status' => $validated['is_active'] ? StatusType::ACTIVE() : StatusType::INACTIVE(),
        ]);

        return back();
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index');
    }
}