<?php

namespace App\Services;

use App\Enums\Storage;
use App\Enums\UploadFileType;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Upload;
use App\Services\Storage\StorageFactory;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public $storageService;

    public function __construct(
        protected StorageFactory $storageFactory,
    ) {
        $this->storageService = $this->storageFactory->make(Storage::CLOUDINARY());
    }

    public function createProduct(CreateProductRequest $request)
    {
        DB::transaction(function () use ($request) {
            $product = Product::create($request->validated());

            // ! Handle images
            if ($request->filled('images')) {
                $images = $request->input('images');
                $imagePaths = [];
                foreach ($images as $image) {
                    $imagePaths[] = [
                        ...$this->uploadProductImage($image, $product),
                        'type' => 'product',
                    ];
                }

                $product->uploads()->createMany($imagePaths);
            }

            return $product;
        });
    }

    public function updateProduct(UpdateProductRequest $request, Product $product)
    {
        DB::transaction(function () use ($request, $product) {
            $product->update($request->validated());

            // ! Handle images
            if ($request->filled('images')) {
                $images = $request->input('images');
                $imagePaths = [];
                foreach ($images as $image) {
                    $imagePaths[] = [
                        ...$this->uploadProductImage($image, $product),
                        'type' => 'product',
                    ];
                }

                $product->uploads()->createMany($imagePaths);
            }

            // ! Delete images
            if ($request->filled('deleted_images')) {
                $deletedImages = $request->input('deleted_images', []);

                // Get uploads that belong to the current product
                $uploads = $product->uploads()->whereIn('id', $deletedImages)->get();

                foreach ($uploads as $upload) {
                    $this->storageService->deleteFileWithModel($upload); // delete from Cloudinary
                    $upload->delete(); // delete from database
                }
            }

            return $product;
        });
    }

    public function uploadProductImage($image, $product)
    {
        return $this->storageService->uploadFileWithBase64(
            $image,
            "products/{$product->id}/" . UploadFileType::IMAGE(),
        );
    }
}