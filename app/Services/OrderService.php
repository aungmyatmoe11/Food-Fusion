<?php

namespace App\Services;

use App\Http\Requests\Order\CreateOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder(CreateOrderRequest $request)
    {
        return DB::transaction(function () use ($request) {
            // Generate order number
            $orderNumber = Order::generateOrderNumber();

            // Calculate totals
            $subtotal = 0;
            $orderItems = [];

            foreach ($request->input('items') as $item) {
                $product = Product::findOrFail($item['product_id']);

                $originalPrice = $product->price;
                $discountPrice = $item['discount_price'] ?? null;
                $isGift = $item['is_gift'] ?? false;

                // Calculate final price
                $finalPrice = $isGift ? 0 : ($discountPrice ?? $originalPrice);
                $lineTotal = $finalPrice * $item['quantity'];

                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'original_price' => $originalPrice,
                    'discount_price' => $discountPrice,
                    'final_price' => $finalPrice,
                    'quantity' => $item['quantity'],
                    'is_gift' => $isGift,
                    'line_total' => $lineTotal,
                ];
            }

            // Handle customer
            $customer = null;
            if ($request->filled('customer_phone')) {
                $customer = Customer::findOrCreateByPhone(
                    $request->input('customer_phone'),
                    $request->only(['customer_name', 'customer_address', 'customer_social_media_name'])
                );
            }

            // Apply custom discount and delivery fee
            $customDiscount = $request->input('custom_discount', 0);
            $deliveryFee = $request->input('delivery_fee', 0);
            $totalAmount = $subtotal - $customDiscount + $deliveryFee;

            // Create order
            $order = Order::create([
                'order_number' => $orderNumber,
                'status' => 'active',
                'subtotal' => $subtotal,
                'custom_discount' => $customDiscount,
                'total_amount' => $totalAmount,
                'notes' => $request->input('notes'),
                'remark' => $request->input('remark'),
                'customer_id' => $customer?->id,
                'order_status' => $request->input('order_status', 'ordered'),
                'delivery_mode' => $request->input('delivery_mode'),
                'delivery_fee' => $deliveryFee,
                'payment_mode' => $request->input('payment_mode', 'cod'),
                'payment_status' => 'pending',
                'delivery_address' => $request->input('delivery_address'),
                'special_instructions' => $request->input('special_instructions'),
            ]);

            // Create order items
            foreach ($orderItems as $orderItem) {
                $order->orderItems()->create($orderItem);
            }

            // Update product stock (optional - if you want to track inventory)
            foreach ($request->input('items') as $item) {
                $product = Product::find($item['product_id']);
                if ($product && !($item['is_gift'] ?? false)) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            return $order;
        });
    }
}
