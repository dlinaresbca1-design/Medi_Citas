<?php

namespace App\Http\Requests;

use App\Models\Medico;
use App\Models\Rol;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Médico (FR-008, HU-008). Al registrar: usuario con rol Médico (creado antes
 * en Gestión de usuarios) sin otro médico asociado, especialidad y centro.
 * El centro no se puede cambiar después (BR-004: un único centro).
 * El teléfono es el del usuario asociado.
 */
class MedicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('telefono'))) {
            $tel = trim($this->input('telefono'));
            $this->merge(['telefono' => $tel === '' ? null : $tel]);
        }
    }

    public function rules(): array
    {
        /** @var Medico|null $medico */
        $medico = $this->route('medico');

        $reglas = [
            'especialidad_id' => ['required', 'integer', 'exists:especialidades,id'],
            'centro_medico_id' => ['required', 'integer', 'exists:centros_medicos,id'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
        ];

        if ($medico === null) {
            $reglas['user_id'] = [
                'required', 'integer', 'exists:users,id',
                function (string $attribute, mixed $value, Closure $fail) {
                    $user = User::with('rol')->find($value);
                    if ($user === null) {
                        return;
                    }
                    if (! $user->tieneRol(Rol::MEDICO)) {
                        $fail('El usuario asociado debe tener el rol Médico.');
                    } elseif (! $user->estado) {
                        $fail('El usuario asociado está desactivado.');
                    } elseif (Medico::where('user_id', $user->id)->exists()) {
                        $fail('Este usuario ya está asociado a otro médico.');
                    }
                },
            ];
        } else {
            $reglas['user_id'] = ['prohibited'];
            $reglas['centro_medico_id'][] = function (string $attribute, mixed $value, Closure $fail) use ($medico) {
                if ((int) $value !== (int) $medico->centro_medico_id) {
                    $fail('Un médico pertenece a un único centro: no se puede asignar a otro centro (BR-004).');
                }
            };
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Seleccione el usuario asociado.',
            'especialidad_id.required' => 'Seleccione la especialidad.',
            'centro_medico_id.required' => 'Seleccione el centro médico.',
            'exists' => 'El valor seleccionado para :attribute no existe.',
            'user_id.prohibited' => 'El usuario asociado no se puede cambiar.',
            'telefono.regex' => 'El teléfono solo puede contener números, espacios, + y - (6 a 20 caracteres).',
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'usuario asociado',
            'especialidad_id' => 'especialidad',
            'centro_medico_id' => 'centro médico',
            'telefono' => 'teléfono',
        ];
    }
}
