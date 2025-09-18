<?php

namespace App\Http\Controllers;

use App\Models\VariantOption;
use App\Models\VariantType;
use Illuminate\Http\Request;

class VariantOptionController extends Controller
{
    public function index(Request $request, VariantType $variantType = null)
    {
        $query = VariantOption::with('variantType');

        if ($variantType) {
            $query->forVariantType($variantType->id);
        }

        if ($request->has('variant_type_id')) {
            $query->forVariantType($request->variant_type_id);
        }

        $variantOptions = $query->ordered()->get();
        $variantTypes = VariantType::ordered()->get();

        return inertia('VariantOptions/Index', [
            'variantOptions' => \App\Http\Resources\Product\VariantOptionResource::collection($variantOptions),
            'variantTypes' => \App\Http\Resources\Product\VariantTypeResource::collection($variantTypes),
            'selectedVariantType' => $variantType ? new \App\Http\Resources\Product\VariantTypeResource($variantType) : null,
        ]);
    }

    public function create(Request $request)
    {
        $variantTypes = VariantType::ordered()->get();
        $selectedVariantType = null;

        if ($request->has('variant_type_id')) {
            $selectedVariantType = VariantType::find($request->variant_type_id);
        }

        return inertia('VariantOptions/Create', [
            'variantTypes' => \App\Http\Resources\Product\VariantTypeResource::collection($variantTypes),
            'selectedVariantType' => $selectedVariantType ? new \App\Http\Resources\Product\VariantTypeResource($selectedVariantType) : null,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'variant_type_id' => 'required|exists:variant_types,id',
            'name' => 'required|string|max:255',
            'value' => 'required|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        // Check for unique value within variant type
        $existingOption = VariantOption::where('variant_type_id', $validated['variant_type_id'])
            ->where('value', $validated['value'])
            ->first();

        if ($existingOption) {
            return back()->withErrors([
                'value' => 'The value must be unique within the variant type'
            ]);
        }

        VariantOption::create($validated);

        return redirect()->route('admin.variant-options.index')
            ->with('success', 'Variant option created successfully!');
    }

    public function show(VariantOption $variantOption)
    {
        $variantOption->load('variantType');

        return inertia('VariantOptions/Show', [
            'variantOption' => new \App\Http\Resources\Product\VariantOptionResource($variantOption),
        ]);
    }

    public function edit(VariantOption $variantOption)
    {
        $variantOption->load('variantType');
        $variantTypes = VariantType::ordered()->get();

        return inertia('VariantOptions/Edit', [
            'variantOption' => new \App\Http\Resources\Product\VariantOptionResource($variantOption),
            'variantTypes' => \App\Http\Resources\Product\VariantTypeResource::collection($variantTypes),
        ]);
    }

    public function update(Request $request, VariantOption $variantOption)
    {
        $validated = $request->validate([
            'variant_type_id' => 'required|exists:variant_types,id',
            'name' => 'required|string|max:255',
            'value' => 'required|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        // Check for unique value within variant type (excluding current option)
        $existingOption = VariantOption::where('variant_type_id', $validated['variant_type_id'])
            ->where('value', $validated['value'])
            ->where('id', '!=', $variantOption->id)
            ->first();

        if ($existingOption) {
            return back()->withErrors([
                'value' => 'The value must be unique within the variant type'
            ]);
        }

        $variantOption->update($validated);

        return redirect()->route('admin.variant-options.index')
            ->with('success', 'Variant option updated successfully!');
    }

    public function destroy(VariantOption $variantOption)
    {
        $variantOption->delete();

        return redirect()->route('admin.variant-options.index')
            ->with('success', 'Variant option deleted successfully!');
    }

    // Get active options for a specific variant type
    public function activeByType(VariantType $variantType)
    {
        $options = $variantType->activeVariantOptions()->ordered()->get();

        return response()->json($options);
    }

    // Update sort order with drag & drop for variant options
    public function updateSortOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:variant_options,id',
            'items.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($validated['items'] as $item) {
            VariantOption::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Sort order updated successfully']);
    }
}
