<?php

namespace App\Http\Requests;

use App\Rules\UnicoSinMayusculas;
use Illuminate\Foundation\Http\FormRequest;

/** Centro médico (FR-006). Obligatorio: nombre (único). Dirección y teléfono opcionales. */
class CentroMedicoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(collect(['nombre', 'direccion', 'telefono'])
            ->filter(fn ($c) => is_string($this->input($c)))
            ->mapWithKeys(fn ($c) => [$c => trim($this->input($c)) === '' ? null : trim($this->input($c))])
            ->all());
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150', new UnicoSinMayusculas('centros_medicos', 'nombre', $this->route('centro')?->id)],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
            'telefono.regex' => 'El teléfono solo puede contener números, espacios, + y - (6 a 20 caracteres).',
        ];
    }

    public function attributes(): array
    {
        return ['nombre' => 'nombre', 'direccion' => 'dirección', 'telefono' => 'teléfono'];
    }
}
