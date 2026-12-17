<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

/**
 * Valor único sin distinguir mayúsculas, igual que los índices
 * LOWER(username) y LOWER(email) de database.sql.
 */
class UnicoSinMayusculas implements ValidationRule
{
    public function __construct(
        private string $tabla,
        private string $columna,
        private ?int $ignorarId = null,
        private ?string $mensaje = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return; // lo informa la regla 'string' del mismo campo
        }

        $existe = DB::table($this->tabla)
            ->whereRaw('LOWER('.$this->columna.') = ?', [mb_strtolower($value)])
            ->when($this->ignorarId, fn ($q) => $q->where('id', '!=', $this->ignorarId))
            ->exists();

        if ($existe) {
            $fail($this->mensaje ?? 'El :attribute ya está registrado.');
        }
    }
}
