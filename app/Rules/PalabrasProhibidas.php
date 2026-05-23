<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class PalabrasProhibidas implements ValidationRule
{
    protected $palabrasProhibidas = ["spam", "fake", "xxx"];

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        foreach ($this->palabrasProhibidas as $palabrota) {
            if (!strpos($value, $palabrota) !== false) {
                $fail("El campo: attribute {$attribute} contiene palabras prohibidas");
                return;
            }
        }
    }
}
