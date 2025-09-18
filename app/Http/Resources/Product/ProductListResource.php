<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isVariant = $this->is_have_variants;

        $variants = $isVariant ? $this->variants->map(function ($variant) {
            return [
                'id' => $variant->id,
                'name' => $variant->variant_name,
                'sku' => $variant->sku,
                'original_price' => floatval($variant->original_price),
                'sale_price' => floatval($variant->sale_price),
                'stock' => floatval($variant->stock),
            ];
        }) : [];

        return [
            'id' => $this->id,
            'name' => $this->name,
            'sku' => $this->sku,
            'slug' => $this->slug,
            'status' => $this->status,
            'is_new' => $this->is_new,
            'description' => $this->description,
            'is_have_variants' => $this->is_have_variants,
            'original_price' => floatval($this->original_price),
            'sale_price' => floatval($this->sale_price),
            'stock' => floatval($this->stock),
            'category' => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ],
            'remark' => $this->remark,
            'created_at' => $this->created_at,
            'variants' => $variants,
        ];
    }
}