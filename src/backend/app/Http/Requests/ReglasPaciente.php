<?php

namespace App\Http\Requests;

use App\Models\Paciente;
use App\Rules\UnicoSinMayusculas;

/**
 * Reglas y mensajes compartidos por los formularios de pacientes
 * (HU-004 y HU-005). Formato del documento: 4 a 20 letras, números o guion
 * (p. ej. "1234567", "1234567-1A", "1234567LP").
 */
trait ReglasPaciente
{
    protected function limpiarEntrada(): void
    {
        $limpio = [];
        foreach (['nombres', 'apellidos', 'correo', 'telefono', 'username', 'documento_identidad'] as $campo) {
            if (is_string($this->input($campo))) {
                $limpio[$campo] = trim($this->input($campo));
            }
        }
        if (isset($limpio['documento_identidad'])) {
            $limpio['documento_identidad'] = Paciente::normalizarDocumento($limpio['documento_identidad']);
        }
        foreach (['correo', 'telefono'] as $opcional) {
            if (isset($limpio[$opcional]) && $limpio[$opcional] === '') {
                $limpio[$opcional] = null;
            }
        }
        $this->merge($limpio);
    }

    protected function reglasDocumento(?int $ignorarPacienteId = null, ?string $mensajeRepetido = null): array
    {
        return [
            'required', 'string', 'max:20', 'regex:/^[A-Z0-9-]{4,20}$/',
            new UnicoSinMayusculas('pacientes', 'documento_identidad', $ignorarPacienteId, $mensajeRepetido),
        ];
    }

    protected function reglasPersonales(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
        ];
    }

    /** Correo de una cuenta: obligatorio y único entre las cuentas (users.email). */
    protected function reglasCorreoCuenta(?int $ignorarUserId = null): array
    {
        return ['required', 'string', 'email', 'max:150', new UnicoSinMayusculas('users', 'email', $ignorarUserId)];
    }

    protected function reglasUsername(): array
    {
        return ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', new UnicoSinMayusculas('users', 'username')];
    }

    protected function reglasPassword(): array
    {
        return ['required', ...GuardarUsuarioRequest::REGLAS_PASSWORD];
    }

    public function messages(): array
    {
        return $this->mensajesBase();
    }

    protected function mensajesBase(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'required_if' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
            'documento_identidad.regex' => 'El documento debe tener de 4 a 20 letras, números o guion, sin espacios.',
            'correo.email' => 'Ingrese un correo electrónico válido.',
            'telefono.regex' => 'El teléfono solo puede contener números, espacios, + y - (6 a 20 caracteres).',
            'username.min' => 'El nombre de usuario debe tener al menos 3 caracteres.',
            'username.regex' => 'El nombre de usuario solo puede contener letras, números, punto, guion y guion bajo.',
            'password.min' => GuardarUsuarioRequest::MENSAJE_PASSWORD,
            'password.regex' => GuardarUsuarioRequest::MENSAJE_PASSWORD,
            'password.not_regex' => GuardarUsuarioRequest::MENSAJE_HASH,
        ];
    }

    public function attributes(): array
    {
        return [
            'nombres' => 'nombres',
            'apellidos' => 'apellidos',
            'documento_identidad' => 'documento de identidad',
            'correo' => 'correo',
            'telefono' => 'teléfono',
            'username' => 'nombre de usuario',
            'password' => 'contraseña',
            'captcha' => 'verificación',
        ];
    }
}
