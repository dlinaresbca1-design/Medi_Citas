<?php

namespace App\Http\Requests;

use App\Models\Paciente;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Registro y edición asistidos por el Personal administrativo (FR-005, HU-005).
 * Obligatorios: nombres, apellidos y documento. Correo y teléfono son
 * opcionales, salvo que se cree la cuenta del paciente o ya la tenga
 * (la cuenta necesita correo para restablecer la contraseña, HU-024).
 */
class PacienteRequest extends FormRequest
{
    use ReglasPaciente;

    public function authorize(): bool
    {
        return true; // el middleware rol:Personal administrativo restringe la ruta
    }

    protected function prepareForValidation(): void
    {
        $this->limpiarEntrada();
    }

    public function rules(): array
    {
        /** @var Paciente|null $paciente */
        $paciente = $this->route('paciente');
        $creaCuenta = ! $paciente && $this->boolean('crear_cuenta');
        $tieneCuenta = $paciente?->tieneCuenta() ?? false;

        return [
            ...$this->reglasPersonales(),
            'documento_identidad' => $this->reglasDocumento($paciente?->id),
            'correo' => ($creaCuenta || $tieneCuenta)
                ? $this->reglasCorreoCuenta($paciente?->user_id)
                : ['nullable', 'string', 'email', 'max:150'],
            'crear_cuenta' => ['sometimes', 'boolean'],
            'username' => $creaCuenta ? $this->reglasUsername() : ['prohibited'],
            'password' => $creaCuenta ? $this->reglasPassword() : ['prohibited'],
        ];
    }
}
