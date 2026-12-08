<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Autorregistro del paciente (FR-004, HU-004). Todos los datos son obligatorios salvo el teléfono. */
class RegistroPacienteRequest extends FormRequest
{
    use ReglasPaciente;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->limpiarEntrada();
    }

    public function rules(): array
    {
        return [
            ...$this->reglasPersonales(),
            // H-06: si el personal ya lo registró sin cuenta, el personal le crea la cuenta
            // (verifica su identidad en persona); el autorregistro no "reclama" fichas ajenas.
            'documento_identidad' => $this->reglasDocumento(null,
                'Este documento ya está registrado. Si se registró en ventanilla, pida al personal administrativo que le cree su cuenta.'),
            'correo' => $this->reglasCorreoCuenta(),
            'username' => $this->reglasUsername(),
            'password' => $this->reglasPassword(),
            'captcha' => ['required', 'string', 'max:10'],
        ];
    }
}
