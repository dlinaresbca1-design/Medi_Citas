<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Horario semanal de un médico (FR-009). dia_semana: 1 = lunes ... 7 = domingo.
 * Genera franjas de duracion_franja_minutos dentro de [hora_inicio, hora_fin).
 */
#[Fillable(['medico_id', 'dia_semana', 'hora_inicio', 'hora_fin', 'duracion_franja_minutos', 'estado'])]
class HorarioAtencion extends Model
{
    public const DIAS = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];

    public const DURACION_POR_DEFECTO = 30;

    protected $table = 'horarios_atencion';

    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
            'dia_semana' => 'integer',
            'duracion_franja_minutos' => 'integer',
        ];
    }

    public function medico(): BelongsTo
    {
        return $this->belongsTo(Medico::class);
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    public function scopeActivos(Builder $q): Builder
    {
        return $q->where('estado', true);
    }

    /** "08:00:00" o "08:00" -> minutos desde la medianoche. */
    public static function aMinutos(string $hora): int
    {
        [$h, $m] = array_map('intval', explode(':', $hora));

        return $h * 60 + $m;
    }

    public static function aHora(int $minutos): string
    {
        return sprintf('%02d:%02d', intdiv($minutos, 60), $minutos % 60);
    }

    /** Franjas completas del horario: [['inicio' => '08:00', 'fin' => '08:30'], ...]. */
    public function franjas(): array
    {
        $inicio = self::aMinutos($this->hora_inicio);
        $fin = self::aMinutos($this->hora_fin);
        $duracion = max(1, (int) $this->duracion_franja_minutos);
        $franjas = [];

        for ($t = $inicio; $t + $duracion <= $fin; $t += $duracion) {
            $franjas[] = ['inicio' => self::aHora($t), 'fin' => self::aHora($t + $duracion)];
        }

        return $franjas;
    }
}
