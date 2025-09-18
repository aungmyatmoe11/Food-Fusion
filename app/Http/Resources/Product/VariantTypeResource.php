<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Resources\Json\JsonResource;

class VariantTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'display_name' => $this->display_name,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,

            // Relationships
            'variant_options' => $this->whenLoaded('variantOptions', function () {
                return VariantOptionResource::collection($this->variantOptions);
            }),
            'active_variant_options' => $this->whenLoaded('activeVariantOptions', function () {
                return VariantOptionResource::collection($this->activeVariantOptions);
            }),

            // Timestamps
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
