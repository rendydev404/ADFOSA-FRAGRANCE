<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidStock implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_numeric($value)) {
            $fail('The :attribute must be a number.');
            return;
        }

        $stock = (int) $value;

        if ($stock < 0) {
            $fail('The :attribute must be at least 0.');
            return;
        }

        if ($stock > 1000000) { // 1 million
            $fail('The :attribute must not be greater than 1,000,000.');
            return;
        }

        if ((string) $stock !== (string) $value) {
            $fail('The :attribute must be a whole number.');
            return;
        }
    }
}