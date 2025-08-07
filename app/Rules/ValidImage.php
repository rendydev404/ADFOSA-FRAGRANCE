<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidImage implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value->isValid()) {
            $fail('The :attribute is not a valid image file.');
            return;
        }

        $mimeType = $value->getMimeType();
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mimeType, $allowedTypes)) {
            $fail('The :attribute must be a JPEG, PNG, or WebP image.');
            return;
        }

        $size = $value->getSize();
        $maxSize = 2 * 1024 * 1024; // 2MB

        if ($size > $maxSize) {
            $fail('The :attribute must not be larger than 2MB.');
            return;
        }

        $image = getimagesize($value->getRealPath());
        if (!$image) {
            $fail('The :attribute is not a valid image.');
            return;
        }

        list($width, $height) = $image;
        $minWidth = 200;
        $minHeight = 200;
        $maxWidth = 4096;
        $maxHeight = 4096;

        if ($width < $minWidth || $height < $minHeight) {
            $fail("The :attribute must be at least {$minWidth}x{$minHeight} pixels.");
            return;
        }

        if ($width > $maxWidth || $height > $maxHeight) {
            $fail("The :attribute must not be larger than {$maxWidth}x{$maxHeight} pixels.");
            return;
        }
    }
}