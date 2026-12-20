<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Phone implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $digits = strlen(preg_replace('/\D/', '', (string) $value));

        if (! preg_match('/^\+?[\d\s().-]+$/', (string) $value) || $digits < 10 || $digits > 15) {
            $fail('site.phone_invalid')->translate();
        }
    }
}
