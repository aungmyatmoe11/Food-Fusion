<?php

namespace App\Http\Requests\Product;

use App\Rules\Base64String;
use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'status' => 'required|string',
            'is_new' => 'boolean',
            'description' => 'nullable|string',
            'sale_price' => 'required|numeric|min:0',
            'original_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'remark' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => ['nullable', new Base64String()],
        ];
    }
}