<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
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
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.is_gift' => 'nullable|boolean',
            'items.*.discount_price' => 'nullable|numeric|min:0',
            'custom_discount' => 'nullable|numeric|min:0',
            'delivery_fee' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'remark' => 'nullable|string',

            // Customer fields
            'customer_phone' => 'nullable|string|max:20',
            'customer_name' => 'nullable|string|max:255',
            'customer_address' => 'nullable|string',
            'customer_social_media_name' => 'nullable|string|max:255',

            // Order status and delivery
            'order_status' => 'nullable|string|in:ordered,packed,pickuped,delivered,return,cancel',
            'delivery_mode' => 'nullable|string|max:100',
            'payment_mode' => 'nullable|string|in:cod,paid,bank_transfer,cash',
            'delivery_address' => 'nullable|string',
            'special_instructions' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'items.required' => 'At least one product must be selected.',
            'items.*.product_id.required' => 'Product selection is required.',
            'items.*.product_id.exists' => 'Selected product does not exist.',
            'items.*.quantity.required' => 'Quantity is required.',
            'items.*.quantity.min' => 'Quantity must be at least 1.',
        ];
    }
}
