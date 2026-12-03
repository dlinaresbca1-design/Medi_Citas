<?php

namespace App\Http\Requests;

use App\Rules\UnicoSinMayusculas;
use Illuminate\Foundation\Http\FormRequest;

/** Especialidad (FR-007). Obligatorio: nombre (único). Descripción opcional. */
class EspecialidadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(collect(['nombre', 'descripcion'])
            ->filter(fn ($c) => is_string($this->input($c)))
            ->mapWithKeys(fn ($c) => [$c => trim($this->input($c)) === '' ? null : trim($this->input($c))])
            ->all());
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100', new UnicoSinMayusculas('especialidades', 'nombre', $this->route('especialidad')?->id)],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
        ];
    }

    public function attributes(): array
    {
        return ['nombre' => 'nombre', 'descripcion' => 'descripción'];
    }
}
