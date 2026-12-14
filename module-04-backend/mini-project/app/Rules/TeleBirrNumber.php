<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TeleBirrNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail('The :attribute must be a valid TeleBirr phone number.');
            return;
        }

        $cleaned = self::normalize($value);

        // Ethiopian mobile numbers must be 10 digits starting with 09 or 07
        // (or +2519/+2517 followed by 8 digits)
        if (!preg_match('/^(09|07)\d{8}$/', $cleaned)) {
            $fail('The :attribute must be a valid TeleBirr Ethiopian phone number (e.g. 0911234567 or +251911234567).');
        }
    }

    /**
     * Normalize phone numbers (strips spaces, dashes, converts +251 or 251 to 0).
     */
    public static function normalize(string $phone): string
    {
        $cleaned = preg_replace('/[\s\-().]/', '', $phone);

        if (str_starts_with($cleaned, '+251')) {
            $cleaned = '0' . substr($cleaned, 4);
        } elseif (str_starts_with($cleaned, '251')) {
            $cleaned = '0' . substr($cleaned, 3);
        }

        return $cleaned;
    }
}
