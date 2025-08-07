<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidPrice implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_numeric($value)) {
            $fail('The :attribute must be a number.');
            return;
        }

        $price = (float) $value;

        if ($price < 0) {
            $fail('The :attribute must be at least 0.');
            return;
        }

        if ($price > 1000000000) { // 1 billion
            $fail('The :attribute must not be greater than 1,000,000,000.');
            return;
        }

        // Check decimal places
        $decimalPlaces = strlen(substr(strrchr((string) $price, "."), 1));
        if ($decimalPlaces > 2) {
            $fail('The :attribute must not have more than 2 decimal places.');
            return;
        }
    }
}