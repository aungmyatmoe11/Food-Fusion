<?php

use App\Enums\UploadFileType;
use Illuminate\Http\UploadedFile;

if (!function_exists('getFileTypeWithFile')) {

    function getFileTypeWithFile(UploadedFile $file)
    {
        $mimeType = $file->getMimeType();

        return $mimeType === 'application/pdf' ? UploadFileType::PDF() : UploadFileType::IMAGE();
    }
}


if (!function_exists('getFileType')) {
    function getFileType(string $base64String): ?string
    {
        // Check if it's a valid base64 format with MIME type
        if (!preg_match('/^data:(image\/\w+|application\/pdf);base64,/', $base64String, $matches)) {
            return null; // Not a valid base64 file
        }

        // Extract MIME type (e.g., image/png, application/pdf)
        $mimeType = $matches[1];

        // Determine file type
        if (str_starts_with($mimeType, 'image/')) {
            return UploadFileType::IMAGE(); // It's an image
        } elseif ($mimeType === 'application/pdf') {
            return UploadFileType::PDF(); // It's a PDF
        }

        return null; // Unknown file type
    }
}
