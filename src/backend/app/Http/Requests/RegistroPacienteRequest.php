<?php

namespace App\Http\Requests;

use App\Rules\UnicoSinMayusculas;
use App\Services\Captcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Autorregistro del paciente (RF-04, HU-004). Todos los datos son obligatorios salvo el teléfono.
 *
 * El bloqueo y el captcha (RNF-14) se comprueban antes que nada. Sin captcha
 * correcto solo se revisa el formato: no se consulta si el documento, el correo
 * o el usuario existen, porque la respuesta revelaría quién es paciente.
 */
class RegistroPacienteRequest extends FormRequest
{
    use ReglasPaciente;

    private bool $captchaCorrecto = false;

    private bool $captchaFallido = false;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->limpiarEntrada();

        $clave = Captcha::claveBloqueoRegistro($this);
        Captcha::exigirSinBloqueo($clave);

        $respuesta = $this->input('captcha');
        if (! is_string($respuesta) || $respuesta === '') {
            return; // sin respuesta no hay intento: lo informan las reglas
        }

        if (Captcha::verificar($this, $respuesta, 'registro')) {
            Captcha::limpiarFallos($clave);
            $this->captchaCorrecto = true;

            return;
        }

        $this->captchaFallido = true;
        Captcha::registrarFallo($clave);
        Captcha::exigirSinBloqueo($clave);
    }

    public function rules(): array
    {
        $reglas = [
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

        return $this->captchaCorrecto ? $reglas : array_map(
            fn (array $campo) => array_filter($campo, fn ($regla) => ! $regla instanceof UnicoSinMayusculas),
            $reglas
        );
    }

    public function after(): array
    {
        return [function (Validator $validador) {
            if ($this->captchaFallido) {
                $validador->errors()->add('captcha', Captcha::MENSAJE_INCORRECTO);
            }
        }];
    }
}
