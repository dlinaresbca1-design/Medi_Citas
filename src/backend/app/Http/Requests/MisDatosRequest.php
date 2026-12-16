<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * El paciente edita sus propios datos (HU-004 CA-08). No cambia su documento
 * ni su nombre de usuario; el correo es obligatorio porque tiene cuenta.
 */
class MisDatosRequest extends FormRequest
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
            'correo' => $this->reglasCorreoCuenta($this->user()->id),
            'documento_identidad' => ['prohibited'],
            'username' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            ...$this->mensajesBase(),
            'documento_identidad.prohibited' => 'El documento de identidad no se puede cambiar. Acuda al personal administrativo.',
            'username.prohibited' => 'El nombre de usuario no se puede cambiar.',
        ];
    }
}
