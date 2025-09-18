<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Upload\UploadResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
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
            'name' => $this->name,
            'sku' => $this->sku,
            'slug' => $this->slug,
            'status' => $this->status,
            'is_new' => $this->is_new,
            'description' => $this->description,
            'is_have_variants' => $this->is_have_variants,
            'original_price' => floatval($this->original_price ?? 0),
            'sale_price' => floatval($this->sale_price ?? 0),
            'stock' => floatval($this->stock ?? 0),
            'category' => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ],
            'remark' => $this->remark,

            // Variants with their images and options (မျိုးကွဲများနှင့် ၎င်းတို့၏ ပုံများနှင့် ရွေးချယ်မှုများ)
            'variants' => $this->when($this->is_have_variants, function () {
                return $this->variants->map(function ($variant) {
                    return [
                        'id' => $variant->id,
                        'status' => $variant->status,
                        'original_price' => floatval($variant->original_price ?? 0),
                        'sale_price' => floatval($variant->sale_price ?? 0),
                        'stock' => intval($variant->stock ?? 0),
                        'description' => $variant->description,

                        // Single variant option ID as expected by form (Form မှ မျှော်လင့်သည့်အတိုင်း တစ်ခုတည်းသော variant option ID)
                        'variant_option' => $variant->variantOptions->first()?->id,

                        // Variant images as URLs for display and base64 for editing (ပြသရန်အတွက် URL များနှင့် ပြင်ဆင်ရန်အတွက် base64 အဖြစ် variant ပုံများ)
                        "images" => UploadResource::collection($variant->uploads),
                    ];
                });
            }),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'uploads' => UploadResource::collection($this->uploads),
        ];
    }
}