<?php

namespace App\Http\Requests\Product;

use App\Rules\Base64String;
use App\Enums\StatusType;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UpdateVariantProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('variantProduct')->id;

        return [
            // Basic product information (အခြေခံ ကုန်ပစ္စည်း အချက်အလက်များ)
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $productId,
            'sku' => 'required|string|max:100|unique:products,sku,' . $productId,
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'remark' => 'nullable|string',
            'status' => ['required', 'string', Rule::in(StatusType::values())],
            'is_new' => 'boolean',

            // Variant system - required for variant products (မျိုးကွဲစနစ် - မျိုးကွဲ ကုန်ပစ္စည်းများ အတွက် လိုအပ်သည်)
            'variants' => 'required|array|min:1',
            'variants.*.id' => 'nullable|exists:product_variants,id',
            'variants.*.status' => ['required', 'string', Rule::in(StatusType::values())],
            'variants.*.original_price' => 'nullable|numeric|min:0',
            'variants.*.sale_price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.description' => 'nullable|string',
            'variants.*.variant_options' => 'required|string|exists:variant_options,id', // Single option ID as string
            'variants.*.images' => 'nullable|array',
            'variants.*.images.*' => ['nullable', new Base64String()],

            'variants.*.deleted_images' => 'nullable|array',
            'variants.*.deleted_images.*' => 'nullable|string|exists:uploads,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'sku.required' => 'Product SKU is required.',
            'sku.unique' => 'This SKU already exists.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category does not exist.',

            'variants.required' => 'At least one variant is required for variant products.',
            'variants.min' => 'At least one variant is required for variant products.',
            'variants.*.variant_option.required' => 'Each variant must have a variant option selected.',
            'variants.*.variant_option.exists' => 'Selected variant option does not exist.',
            'variants.*.sale_price.required' => 'Sale price is required for each variant.',
            'variants.*.sale_price.min' => 'Sale price must be at least 0.',
            'variants.*.stock.required' => 'Stock quantity is required for each variant.',
            'variants.*.stock.min' => 'Stock quantity must be at least 0.',
            'variants.*.deleted_images.required' => 'Deleted images are required for each variant.',
            'variants.*.deleted_images.array' => 'Deleted images must be an array.',
            'variants.*.deleted_images.*.string' => 'Deleted image must be a string.',
            'variants.*.deleted_images.*.exists' => 'Deleted image does not exist.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Automatically set is_have_variants to true for variant products
        $this->merge([
            'is_have_variants' => true,
        ]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $variants = $this->input('variants', []);
            $product = $this->route('variantProduct');

            foreach ($variants as $index => $variant) {
                if (isset($variant['deleted_images']) && is_array($variant['deleted_images'])) {
                    $invalidIds = collect($variant['deleted_images'])->reject(function ($id) use ($product) {
                        return DB::table('uploads')
                            ->where('id', $id)
                            ->where('uploadable_id', $product->id)
                            ->where('uploadable_type', Product::class)
                            ->exists();
                    });

                    if ($invalidIds->isNotEmpty()) {
                        $validator->errors()->add(
                            "variants.$index.deleted_images",
                            'Some uploaded image IDs are invalid or do not belong to this product: ' . $invalidIds->implode(', ')
                        );
                    }
                }
            }
        });
    }
}