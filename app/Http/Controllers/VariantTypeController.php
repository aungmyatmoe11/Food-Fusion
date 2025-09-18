<?php

namespace App\Http\Controllers;

use App\Models\VariantType;
use App\Http\Resources\Product\VariantTypeResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VariantTypeController extends Controller
{
    public function index()
    {
        $variantTypes = VariantType::with('variantOptions')
            ->ordered()
            ->get();

        return inertia('VariantTypes/Index', [
            'variantTypes' => VariantTypeResource::collection($variantTypes),
        ]);
    }

    public function create()
    {
        return inertia('VariantTypes/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:variant_types',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'variant_options' => 'array',
            'variant_options.*.name' => 'required|string|max:255',
            'variant_options.*.value' => 'nullable|string|max:255',
        ]);

        // Create variant type with options (Variant type နှင့် options များကို တစ်ခါတည်း ဖန်တီးခြင်း)
        DB::transaction(function () use ($validated) {
            $variantOptions = $validated['variant_options'] ?? [];
            unset($validated['variant_options']);

            $variantType = VariantType::create($validated);

            // Create variant options for this type
            foreach ($variantOptions as $optionData) {
                $variantType->variantOptions()->create([
                    'name' => $optionData['name'],
                    'value' => $optionData['value'] ?? null,
                ]);
            }
        });

        return redirect()->route('admin.variant-types.index')
            ->with('success', 'Variant type with options created successfully!');
    }

    public function show(VariantType $variantType)
    {
        $variantType->load('variantOptions');

        return inertia('VariantTypes/Show', [
            'variantType' => new VariantTypeResource($variantType),
        ]);
    }

    public function edit(VariantType $variantType)
    {
        $variantType->load('variantOptions');

        return inertia('VariantTypes/Edit', [
            'variantType' => new VariantTypeResource($variantType),
        ]);
    }

    public function update(Request $request, VariantType $variantType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:variant_types,slug,' . $variantType->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'variant_options' => 'array',
            'variant_options.*.id' => 'nullable|exists:variant_options,id',
            'variant_options.*.name' => 'required|string|max:255',
            'variant_options.*.value' => 'nullable|string|max:255',
        ]);

        // Update variant type with options (Variant type နှင့် options များကို တစ်ခါတည်း အပ်ဒိတ်လုပ်ခြင်း)
        DB::transaction(function () use ($validated, $variantType) {
            $variantOptions = $validated['variant_options'] ?? [];
            unset($validated['variant_options']);

            $variantType->update($validated);

            // Get current option IDs from request
            $optionIds = collect($variantOptions)->pluck('id')->filter();

            // Delete options not in the request
            $variantType->variantOptions()->whereNotIn('id', $optionIds)->delete();

            // Create or update options
            foreach ($variantOptions as $optionData) {
                if (isset($optionData['id']) && $optionData['id']) {
                    // Update existing option
                    $option = $variantType->variantOptions()->find($optionData['id']);
                    if ($option) {
                        $option->update([
                            'name' => $optionData['name'],
                            'value' => $optionData['value'] ?? null,
                        ]);
                    }
                } else {
                    // Create new option
                    $variantType->variantOptions()->create([
                        'name' => $optionData['name'],
                        'value' => $optionData['value'] ?? null,
                    ]);
                }
            }
        });

        return redirect()->route('admin.variant-types.index')
            ->with('success', 'Variant type with options updated successfully!');
    }

    public function destroy(VariantType $variantType)
    {
        $variantType->delete();

        return redirect()->route('admin.variant-types.index')
            ->with('success', 'Variant type deleted successfully!');
    }

    // API endpoint for getting active variant types (for product form)
    public function active()
    {
        $variantTypes = VariantType::active()
            ->with(['activeVariantOptions' => function ($query) {
                $query->ordered();
            }])
            ->ordered()
            ->get();

        return response()->json(VariantTypeResource::collection($variantTypes));
    }

    // Update sort order with drag & drop
    public function updateSortOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:variant_types,id',
            'items.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($validated['items'] as $item) {
            VariantType::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Sort order updated successfully']);
    }
}