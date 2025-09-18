<?php

namespace App\Services\Storage;

use App\Models\Upload;
use Illuminate\Http\UploadedFile;

interface StorageServiceInterface
{
    public function uploadFileWithMultiPart(
        UploadedFile $file,
        string $prefix,
        ?string $fileName = null,
        ?array $transformations = []
    ): array;

    public function uploadFileWithBase64(
        string $base64String,
        string $prefix,
        ?string $fileName = null,
        ?array $transformations = []
    ): array;

    public function deleteFileWithModel(Upload $image);
}