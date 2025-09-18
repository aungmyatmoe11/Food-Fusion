<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'sku' => $this->sku,
            'name' => $this->name,
            'variant_name' => $this->variant_name,
            'full_name' => $this->full_name,
            'status' => $this->status,

            // Pricing
            'sale_price' => $this->sale_price,
            'original_price' => $this->original_price,
            'final_sale_price' => $this->final_sale_price,
            'final_original_price' => $this->final_original_price,

            // Stock
            'stock' => $this->stock,
            'is_low_stock' => $this->isLowStock(),
            'is_out_of_stock' => $this->isOutOfStock(),

            // Additional info
            'description' => $this->description,

            // Relationships
            'variant_options' => VariantOptionResource::collection($this->whenLoaded('variantOptions')),
            'uploads' => $this->whenLoaded('uploads'),

            // Timestamps
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
