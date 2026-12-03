<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Horario de atención (FR-009, HU-009).
 * Al registrar se eligen uno o más días (se crea un horario por día).
 * Al editar se cambia un horario (un día).
 * La duración de la franja es opcional: si no se envía, 30 minutos.
 */
class HorarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $esEdicion = $this->route('horario') !== null;

        $reglas = [
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i'],
            'duracion_franja_minutos' => ['sometimes', 'required', 'integer', 'min:5', 'max:240'],
        ];

        if ($esEdicion) {
            $reglas['dia_semana'] = ['required', 'integer', 'between:1,7'];
        } else {
            $reglas['medico_id'] = ['required', 'integer', 'exists:medicos,id'];
            $reglas['dias'] = ['required', 'array', 'min:1'];
            $reglas['dias.*'] = ['integer', 'between:1,7', 'distinct'];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'dias.min' => 'Seleccione al menos un día.',
            'date_format' => 'Ingrese la :attribute en formato HH:MM.',
            'duracion_franja_minutos.min' => 'La duración de la franja debe ser de al menos 5 minutos.',
            'duracion_franja_minutos.max' => 'La duración de la franja no puede superar 240 minutos.',
            'between' => 'Día no válido.',
            'distinct' => 'Hay días repetidos.',
        ];
    }

    public function attributes(): array
    {
        return [
            'medico_id' => 'médico',
            'dias' => 'días',
            'dia_semana' => 'día',
            'hora_inicio' => 'hora de inicio',
            'hora_fin' => 'hora de fin',
            'duracion_franja_minutos' => 'duración de franja',
        ];
    }
}
