<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NciSenegalaisRule implements ValidationRule
{

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^[1-2]\d{12}$/', $value)) {
            $fail("Le numéro NCI doit être composé de 13 chiffres et commencer par 1 ou 2.");
        }
    }
}