<?php

namespace App\Http\Requests\Product;

use App\Models\Product;
use App\Rules\Base64String;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // update as needed
    }

    public function rules(): array
    {
        $product = $this->route('product'); // from route model binding

        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku,' . $product->id],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug,' . $product->id],
            'status' => ['required', 'string'],
            'is_new' => ['boolean'],
            'description' => ['nullable', 'string'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'original_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'remark' => ['nullable', 'string'],

            'deleted_images' => ['nullable', 'array'],
            'deleted_images.*' => ['string', 'ulid'], // validate each ID as ULID
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $deletedImages = $this->input('deleted_images', []);
            $product = $this->route('product');

            if (!is_array($deletedImages) || !$product) {
                return;
            }

            $invalidIds = collect($deletedImages)->reject(function ($id) use ($product) {
                return DB::table('uploads')
                    ->where('id', $id)
                    ->where('uploadable_id', $product->id)
                    ->where('uploadable_type', Product::class)
                    ->exists();
            });

            if ($invalidIds->isNotEmpty()) {
                $validator->errors()->add(
                    'deleted_images',
                    'Some uploaded image IDs are invalid or do not belong to this product: ' . $invalidIds->implode(', ')
                );
            }
        });
    }
}