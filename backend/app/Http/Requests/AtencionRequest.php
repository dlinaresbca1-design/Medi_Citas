<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Información clínica (FR-018). Obligatorio: diagnóstico (como en
 * database.sql, H-09). Receta, indicaciones y exámenes son opcionales;
 * el indicador de próxima visita es sí/no (por defecto no).
 */
class AtencionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $limpio = [];
        foreach (['diagnostico', 'receta', 'indicaciones', 'examenes_solicitados'] as $campo) {
            if (is_string($this->input($campo))) {
                $valor = trim($this->input($campo));
                $limpio[$campo] = $valor === '' ? null : $valor;
            }
        }
        $this->merge($limpio);
    }

    public function rules(): array
    {
        return [
            'diagnostico' => ['required', 'string', 'max:5000'],
            'receta' => ['nullable', 'string', 'max:5000'],
            'indicaciones' => ['nullable', 'string', 'max:5000'],
            'examenes_solicitados' => ['nullable', 'string', 'max:5000'],
            'requiere_proxima_visita' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'diagnostico.required' => 'El diagnóstico es obligatorio.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
            'requiere_proxima_visita.boolean' => 'Indique sí o no para la próxima visita.',
        ];
    }

    public function attributes(): array
    {
        return [
            'diagnostico' => 'diagnóstico',
            'receta' => 'receta',
            'indicaciones' => 'indicaciones',
            'examenes_solicitados' => 'exámenes solicitados',
        ];
    }
}
