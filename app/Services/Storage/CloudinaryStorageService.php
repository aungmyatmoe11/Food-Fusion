<?php

namespace App\Services\Storage;

use Exception;
use App\Enums\UploadFileType;
use App\Models\Upload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class CloudinaryStorageService implements StorageServiceInterface
{
    public function uploadFileWithMultiPart(
        UploadedFile $file,
        string $prefix,
        ?string $fileName = null,
        ?array $transformations = []
    ): array {
        $filename = $fileName ?? $file->getClientOriginalName();

        $uploadedFile = Cloudinary::upload($file->getRealPath(), array_merge([
            'folder' => $prefix,
            'quality' => 'auto', // Default to auto quality
            'crop' => 'scale',  // Default crop behavior
            'resource_type' => 'auto',
            // 'quality' => 'auto'  // This will automatically adjust the quality
            // 'quality' => 'auto:good',  // Set quality to good for better quality
            // 'width' => $width,    // Dynamic width
            // 'height' => $height,  // Dynamic height
            // 'crop' => 'fill'      // Adjust crop to fill the size
        ], $transformations));

        return [
            'file_name' => $filename,
            'file_path' => $uploadedFile->getSecurePath(),
            'file_type' => getFileTypeWithFile($file),
            'public_id' => $uploadedFile->getPublicId(),
        ];
    }

    public function uploadFileWithBase64(
        string $base64String,
        string $prefix,
        ?string $fileName = null,
        ?array $transformations = []
    ): array {
        try {
            $fileType = getFileType($base64String);

            $uploadedFile = Cloudinary::upload($base64String, [
                // 'folder' => $prefix,
                'folder' => "testing",
                'quality' => 'auto',
                'crop' => 'scale',
                // 'resource_type' => $resourceType,
                'resource_type' => 'auto',
                // 'format' => $fileType === UploadFileType::PDF() ? UploadFileType::PDF() : null,
                'format' =>  null,
                'type' => 'upload'
                // 'delivery_type' => 'upload', // 🔹 Use "upload" instead of "raw"
            ]);

            return [
                'file_name' => $fileName ?? Str::uuid(),
                'file_path' => $uploadedFile->getSecurePath(),
                'file_type' => $fileType,
                'public_id' => $uploadedFile->getPublicId(),
            ];
        } catch (Exception $e) {
            Log::error("Cloudinary Upload Error: " . $e->getMessage());
            throw $e;
        }
    }

    public function deleteFileWithModel(Upload $image)
    {
        if ($image) {
            Cloudinary::destroy($image->public_id);
            $image->delete();
        }
    }

    // /**
    //  * Get the image URLs for a specific model and type.
    //  *
    //  * @param Model $model
    //  * @param string $public
    //  * @return string|null
    //  */
    // public function getImageUrlByPublicId(Model $model, string $public_id)
    // {
    //     return $model->files()->where('public_id', $public_id)->first()?->url;
    // }

    // /**
    //  * Get the image URLs for a specific model and type.
    //  *
    //  * @param Model $model
    //  * @param string $type
    //  * @return array|string|null
    //  */
    // public function getImageUrls(Model $model, string $type)
    // {
    //     $images = $model->files()->where('type', $type)->get();

    //     // If type allows multiple images, return an array
    //     return $images->pluck('file_path')->toArray();
    // }

    // public function transformImage($imagePublicId)
    // {
    //     $transformedImageUrl = Cloudinary::image($imagePublicId)->quality('auto')->toUrl();

    //     // Return transformed image URL
    //     return $transformedImageUrl;
    // }

    // public function downloadImage($imagePublicId)
    // {
    //     $downloadLink = Cloudinary::download($imagePublicId)->quality('auto')->toUrl();

    //     return $downloadLink;
    // }
}