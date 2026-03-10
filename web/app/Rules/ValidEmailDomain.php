<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidEmailDomain implements ValidationRule
{
    /**
     * Daftar domain email yang diizinkan
     */
    private const ALLOWED_DOMAINS = [
        'gmail.com',
        'yahoo.com',
        'yahoo.co.id',
        'outlook.com',
        'hotmail.com',
        'icloud.com',
        'live.com',
    ];

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Extract domain from email
        $domain = strtolower(substr(strrchr($value, "@"), 1));
        
        // Check if domain is in allowed list
        if (!in_array($domain, self::ALLOWED_DOMAINS)) {
            $allowedDomainsString = implode(', ', self::ALLOWED_DOMAINS);
            $fail("Email harus menggunakan domain yang valid: {$allowedDomainsString}");
        }
    }
}
