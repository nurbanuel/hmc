<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Accepts site paths (/hizmetler, #bolum) and http(s), mailto or tel links; rejects javascript: and similar schemes.
 */
class SafeUrl implements ValidationRule
{
    public function __construct(private readonly bool $httpsOnly = false) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = trim((string) $value);
        $valid = $this->httpsOnly
            ? filter_var($value, FILTER_VALIDATE_URL) && str_starts_with($value, 'https://')
            : preg_match('#^(/(?!/)|\#)#', $value) || (filter_var($value, FILTER_VALIDATE_URL) && preg_match('#^(https?://|mailto:|tel:)#i', $value));

        if (! $valid) {
            $fail($this->httpsOnly ? 'Bağlantı https:// ile başlayan geçerli bir adres olmalıdır.' : 'Bağlantı /sayfa-adi veya https://… biçiminde olmalıdır.');
        }
    }
}
