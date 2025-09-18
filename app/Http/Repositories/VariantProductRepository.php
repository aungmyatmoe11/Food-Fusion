<?php

namespace App\Http\Repositories;

use App\Enums\Storage;
use App\Enums\UploadFileType;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Upload;
use App\Services\Storage\StorageFactory;

class VariantProductRepository
{
    public $storageService;

    public function __construct(
        protected StorageFactory $storageFactory,
    ) {
        $this->storageService = $this->storageFactory->make(Storage::CLOUDINARY());
    }

    /**
     * Create variant product with its variants (Variant product နှင့် variants များကို ဖန်တီးခြင်း)
     */
    public function createVariantProduct(array $productData, array $variants = []): Product
    {
        // Ensure is_have_variants is true
        $productData['is_have_variants'] = true;

        $product = Product::create($productData);

        // Create variants if provided
        if (!empty($variants)) {
            $this->createProductVariants($product, $variants);
        }

        return $product;
    }

    /**
     * Create product variants with images (Product variants များကို ပုံများပါ ဖန်တီးခြင်း)
     */
    protected function createProductVariants(Product $product, array $variants): void
    {
        foreach ($variants as $variantData) {
            // variant_option is a single string id
            $variantOption = $variantData['variant_option'] ?? null;
            $variantImages = $variantData['images'] ?? [];

            // Remove non-database fields
            unset($variantData['variant_option'], $variantData['images']);

            $this->createProductVariant($product, $variantData, $variantOption, $variantImages);
        }
    }


    /**
     * Create a product variant and attach a single variant option by its id.
     *
     * @param Product $product
     * @param array $variantData
     * @param int|string|null $variantOption  // This is the id of VariantOption
     * @param array $variantImages
     */
    protected function createProductVariant(Product $product, array $variantData, $variantOption, $variantImages)
    {
        $variantData['product_id'] = $product->id;

        // Generate SKU if not provided
        if (empty($variantData['sku'])) {
            $variantData['sku'] = ProductVariant::generateSku($product);
        }

        $variant = ProductVariant::create($variantData);


        // Attach variant option by id (single id of VariantOption)
        if (!empty($variantOption)) {
            $variant->variantOptions()->attach($variantOption);
            $variant->updateVariantName();
        }

        // Handle variant images (variant ပုံများကို ကိုင်တွယ်ခြင်း)
        if (!empty($variantImages)) {
            $this->createVariantImages($variant, $variantImages);
        }
    }

    /**
     * Update variant product and its variants (Variant product နှင့် variants များကို အပ်ဒိတ်လုပ်ခြင်း)
     */
    public function updateVariantProduct(Product $product, array $productData, array $variants = [], array $deletedVariantImages = []): Product
    {
        // Ensure is_have_variants remains true
        $productData['is_have_variants'] = true;

        $product->update($productData);

        // Update variants
        $this->updateProductVariants($product, $variants);

        return $product;
    }


    /**
     * Update product variants with images (Product variants များကို ပုံများပါ အပ်ဒိတ်လုပ်ခြင်း)
     */
    protected function updateProductVariants(Product $product, array $variants): void
    {
        foreach ($variants as $variantData) {
            $variantOption = $variantData['variant_option'] ?? null;
            $variantImages = $variantData['images'] ?? [];
            $variantDeleteImages = $variantData['deleted_images'] ?? [];

            // Remove non-database fields
            unset($variantData['variant_option'], $variantData['images']);

            if (isset($variantData['id'])) {
                // Update existing variant (ရှိပြီးသား variant ကို အပ်ဒိတ်လုပ်ခြင်း)
                $variant = $product->variants()->find($variantData['id']);
                if ($variant) {
                    $variant->update($variantData);

                    // Update variant option (variant option ကို အပ်ဒိတ်လုပ်ခြင်း)
                    if ($variantOption) {
                        $variant->variantOptions()->sync([$variantOption]);
                        $variant->updateVariantName();
                    }

                    // Handle variant images - replace all images (variant ပုံများကို အစားထိုးခြင်း)
                    if (!empty($variantImages)) {
                        $this->createVariantImages($variant, $variantImages);
                    }

                    // Handle deleted variant images (ဖျက်ပစ်ခဲ့သော variant ပုံများကို ကိုင်တွယ်ခြင်း)
                    if (!empty($variantDeleteImages)) {
                        $this->handleDeletedVariantImages($variantDeleteImages, $variant);
                    }
                }
            } else {
                $this->createProductVariant($product, $variantData, $variantOption, $variantImages);
            }
        }
    }

    /**
     * Create variant images from base64 data (Base64 ဒေတာမှ variant ပုံများ ဖန်တီးခြင်း)
     */
    protected function createVariantImages(ProductVariant $variant, array $images): void
    {

        $imagePaths = [];

        foreach ($images as $imageBase64) {
            if (!empty($imageBase64)) {
                $upload = $this->uploadVariantImage($imageBase64, $variant);
                $imagePaths[] = [
                    ...$upload,
                    'type' => 'variant-product',
                ];
            }
        }

        $variant->uploads()->createMany($imagePaths);
    }

    protected function handleDeletedVariantImages(array $deletedImageIds, ProductVariant $variant): void
    {
        foreach ($deletedImageIds as $imageId) {
            $upload = $variant->uploads()->find($imageId);

            if ($upload) {
                $this->storageService->deleteFileWithModel($upload);
                $upload->delete();
            }
        }
    }

    /**
     * Get variant product with full relations (Variant product ကို relation များ အပြည့်အစုံ ရယူခြင်း)
     */
    public function getVariantProductWithRelations(Product $product): Product
    {
        return $product->load([
            'category',
            'uploads',
            'variants.variantOptions.variantType',
            'variants.uploads',
            'activeVariants.variantOptions.variantType',
            'activeVariants.uploads'
        ]);
    }

    /**
     * Upload variant image (Variant image upload လုပ်ခြင်း)
     */
    private function uploadVariantImage($image, $variant)
    {
        return $this->storageService->uploadFileWithBase64(
            $image,
            "products/{$variant->product_id}/variants/{$variant->id}/" . UploadFileType::IMAGE(),
        );
    }
}