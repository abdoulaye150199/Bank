<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TelephoneSenegalaisRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Format téléphone Sénégalais : +221 77 123 45 67
        if (!preg_match('/^\+221(77|78|75|70|76)\d{7}$/', $value)) {
            $fail("Le numéro de téléphone doit être au format sénégalais (+221 suivi d'un préfixe valide (70,75,76,77,78) et 7 chiffres).");
        }
    }
}