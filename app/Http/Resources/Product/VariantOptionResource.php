<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Resources\Json\JsonResource;

class VariantOptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'variant_type_id' => $this->variant_type_id,
            'name' => $this->name,
            'value' => $this->value,
            'full_name' => $this->full_name,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,

            // Relationships
            'variant_type' => new VariantTypeResource($this->whenLoaded('variantType')),

            // Timestamps
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
