<?php

namespace App\Http\Resources\OrderItem;

use App\Http\Resources\Product\ProductListResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product_name' => $this->product_name,
            'product_sku' => $this->product_sku,
            'original_price' => $this->original_price,
            'discount_price' => $this->discount_price,
            'final_price' => $this->final_price,
            'quantity' => $this->quantity,
            'is_gift' => $this->is_gift,
            'line_total' => $this->line_total,
            'product' => new ProductListResource($this->whenLoaded('product')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
