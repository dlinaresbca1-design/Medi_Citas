<?php

namespace App\Http\Requests;

use App\Models\Rol;
use App\Models\User;
use App\Rules\UnicoSinMayusculas;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Datos de un usuario interno (RF-03, HU-003). Sirve para crear y editar:
 * al editar, la contraseña es opcional (vacía = no se cambia).
 */
class GuardarUsuarioRequest extends FormRequest
{
    /** Reglas de contraseña: mínimo 8 caracteres, con letras y números. */
    public const REGLAS_PASSWORD = ['string', 'min:8', 'max:255', 'regex:/[A-Za-z]/', 'regex:/[0-9]/'];

    public const MENSAJE_PASSWORD = 'La contraseña debe tener al menos 8 caracteres e incluir letras y números.';

    public function authorize(): bool
    {
        return true; // el middleware rol:Administrador ya restringe la ruta
    }

    protected function prepareForValidation(): void
    {
        $limpio = [];
        foreach (['nombres', 'apellidos', 'email', 'telefono', 'username'] as $campo) {
            if (is_string($this->input($campo))) {
                $limpio[$campo] = trim($this->input($campo));
            }
        }
        if (isset($limpio['telefono']) && $limpio['telefono'] === '') {
            $limpio['telefono'] = null;
        }
        $this->merge($limpio);
    }

    public function rules(): array
    {
        /** @var User|null $usuario */
        $usuario = $this->route('usuario');
        $id = $usuario?->id;

        return [
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', new UnicoSinMayusculas('users', 'email', $id)],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', new UnicoSinMayusculas('users', 'username', $id)],
            'password' => [$id ? 'nullable' : 'required', ...self::REGLAS_PASSWORD],
            'rol_id' => [
                'required',
                'integer',
                'exists:roles,id',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (Rol::whereKey($value)->value('nombre') === Rol::PACIENTE) {
                        $fail('Las cuentas de pacientes se registran desde el módulo Pacientes.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser un texto.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
            'email.email' => 'Ingrese un correo electrónico válido.',
            'telefono.regex' => 'El teléfono solo puede contener números, espacios, + y - (6 a 20 caracteres).',
            'username.min' => 'El nombre de usuario debe tener al menos 3 caracteres.',
            'username.regex' => 'El nombre de usuario solo puede contener letras, números, punto, guion y guion bajo.',
            'password.min' => self::MENSAJE_PASSWORD,
            'password.regex' => self::MENSAJE_PASSWORD,
            'rol_id.exists' => 'El rol seleccionado no existe.',
            'rol_id.integer' => 'El rol seleccionado no es válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombres' => 'nombres',
            'apellidos' => 'apellidos',
            'email' => 'correo',
            'telefono' => 'teléfono',
            'username' => 'nombre de usuario',
            'password' => 'contraseña',
            'rol_id' => 'rol',
        ];
    }
}
