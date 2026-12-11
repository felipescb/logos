<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class CepValidation implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return; // Allow empty values (nullable)
        }

        // Remove any non-numeric characters
        $cep = preg_replace('/[^0-9]/', '', $value);

        // Check if CEP has 8 digits
        if (strlen($cep) !== 8) {
            $fail('O CEP deve conter 8 dígitos.');

            return;
        }

        // Check for invalid patterns (all same digits)
        if (preg_match('/(\d)\1{7}/', $cep)) {
            $fail('O CEP informado é inválido.');
        }
    }
}
