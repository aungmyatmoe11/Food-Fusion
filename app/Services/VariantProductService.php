<?php

namespace App\Services;

use App\Http\Repositories\VariantProductRepository;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class VariantProductService
{
    public function __construct(
        protected VariantProductRepository $variantProductRepo,
    ) {}

    /**
     * Create variant product with variants and uploads (Variant product ကို variants နှင့် uploads များပါ ဖန်တီးခြင်း)
     */
    public function createVariantProduct(array $productData, array $variants = []): Product
    {
        return DB::transaction(function () use ($productData, $variants) {
            // Process variant images before creating the product (Product ဖန်တီးခြင်းမတိုင်မီ variant ပုံများကို လုပ်ဆောင်ခြင်း)
            $processedVariants = $this->processVariantImages($variants);

            // Create the variant product
            $product = $this->variantProductRepo->createVariantProduct($productData, $processedVariants);

            return $product;
        });
    }

    /**
     * Update variant product with variants and uploads (Variant product ကို variants နှင့် uploads များပါ အပ်ဒိတ်လုပ်ခြင်း)
     */
    public function updateVariantProduct(Product $product, array $productData, array $variants = [], array $uploads = []): Product
    {
        return DB::transaction(function () use ($product, $productData, $variants, $uploads) {
            // Handle deleted variant images (ဖျက်ပစ်ခဲ့သော variant ပုံများကို ကိုင်တွယ်ခြင်း)
            $deletedVariantImages = $productData['deleted_variant_images'] ?? [];
            unset($productData['deleted_variant_images']);

            // Process variant images before updating (အပ်ဒိတ်လုပ်ခြင်းမတိုင်မီ variant ပုံများကို လုပ်ဆောင်ခြင်း)
            $processedVariants = $this->processVariantImages($variants);

            // Update the variant product
            $product = $this->variantProductRepo->updateVariantProduct($product, $productData, $processedVariants, $deletedVariantImages);

            return $product;
        });
    }

    /**
     * Process variant images - convert base64 to actual uploads (Variant ပုံများကို လုပ်ဆောင်ခြင်း - base64 ကို အမှန်တကယ် uploads များအဖြစ် ပြောင်းလဲခြင်း)
     */
    protected function processVariantImages(array $variants): array
    {
        foreach ($variants as &$variant) {
            if (isset($variant['images']) && !empty($variant['images'])) {
                $processedImages = [];
                foreach ($variant['images'] as $imageBase64) {
                    if (!empty($imageBase64) && is_string($imageBase64)) {
                        // Keep base64 data for now, will be processed after variant creation
                        $processedImages[] = $imageBase64;
                    }
                }
                $variant['images'] = $processedImages;
            }
        }
        return $variants;
    }

    /**
     * Get variant product statistics (Variant product အချက်အလက်များ ရယူခြင်း)
     */
    public function getVariantProductStats(Product $product): array
    {
        $product = $this->variantProductRepo->getVariantProductWithRelations($product);

        $totalVariants = $product->variants->count();
        $activeVariants = $product->variants->where('status', 'active')->count();
        $totalStock = $product->variants->sum('stock');
        $totalValue = $product->variants->sum(function ($variant) {
            return $variant->stock * $variant->sale_price;
        });

        $priceRange = [
            'min' => $product->variants->min('sale_price'),
            'max' => $product->variants->max('sale_price'),
        ];

        // Count variant images (variant ပုံများ ရေတွက်ခြင်း)
        $totalVariantImages = $product->variants->sum(function ($variant) {
            return $variant->uploads->where('type', 'variant_image')->count();
        });

        return [
            'total_variants' => $totalVariants,
            'active_variants' => $activeVariants,
            'inactive_variants' => $totalVariants - $activeVariants,
            'total_stock' => $totalStock,
            'total_value' => $totalValue,
            'price_range' => $priceRange,
            'has_images' => $product->uploads->isNotEmpty() || $totalVariantImages > 0,
            'image_count' => $product->uploads->count(),
            'variant_image_count' => $totalVariantImages,
        ];
    }
}