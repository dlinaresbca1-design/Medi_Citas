<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Crear la cuenta de un paciente registrado sin cuenta (HU-005, resuelve H-06). */
class CuentaPacienteRequest extends FormRequest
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
            'correo' => $this->reglasCorreoCuenta(),
            'username' => $this->reglasUsername(),
            'password' => $this->reglasPassword(),
        ];
    }
}
