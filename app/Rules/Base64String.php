<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Base64String implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Check if the string is a valid base64 format (image or pdf)
        if (!preg_match('/^data:(image\/\w+|application\/pdf);base64,/', $value, $type)) {
            $fail('The :attribute must be a valid base64 encoded image or PDF.');
            return;
        }

        $data = substr($value, strpos($value, ',') + 1);
        $data = base64_decode($data);

        if ($data === false) {
            $fail('The :attribute must be a valid base64 encoded file.');
            return;
        }

        // Check the MIME type of the decoded data
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_buffer($finfo, $data);
        finfo_close($finfo);

        // Allow only images and PDFs
        if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'])) {
            $fail('The :attribute must be a valid base64 encoded image or PDF.');
        }
    }
}
