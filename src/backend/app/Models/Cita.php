<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * Cita (RF-11 a RF-19). Estados: confirmada, atendida, cancelada,
 * no_asistio, reprogramada. Solo una cita confirmada ocupa su franja (BR-002)
 * y cuenta para el límite de una por paciente y día (BR-001).
 */
#[Fillable([
    'paciente_id', 'medico_id', 'especialidad_id', 'centro_medico_id', 'horario_atencion_id',
    'fecha', 'hora_inicio', 'hora_fin', 'motivo', 'estado', 'cita_original_id', 'user_id', 'archivado_en',
])]
class Cita extends Model
{
    public const CONFIRMADA = 'confirmada';

    public const ATENDIDA = 'atendida';

    public const CANCELADA = 'cancelada';

    public const NO_ASISTIO = 'no_asistio';

    public const REPROGRAMADA = 'reprogramada';

    public const ESTADOS = [
        self::CONFIRMADA => 'Confirmada',
        self::ATENDIDA => 'Atendida',
        self::CANCELADA => 'Cancelada',
        self::NO_ASISTIO => 'No asistió',
        self::REPROGRAMADA => 'Reprogramada',
    ];

    /** BR-003: cancelar o reprogramar hasta 2 horas antes (inclusivo, H-03). */
    public const HORAS_LIMITE_CAMBIO = 2;

    protected $table = 'citas';

    protected function casts(): array
    {
        return [
            'fecha' => 'date:Y-m-d',
            'archivado_en' => 'datetime',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function medico(): BelongsTo
    {
        return $this->belongsTo(Medico::class);
    }

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class);
    }

    public function centroMedico(): BelongsTo
    {
        return $this->belongsTo(CentroMedico::class);
    }

    public function registradaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function citaOriginal(): BelongsTo
    {
        return $this->belongsTo(self::class, 'cita_original_id');
    }

    /** Información clínica (solo para el médico de la cita, BR-011). */
    public function atencion(): HasOne
    {
        return $this->hasOne(Atencion::class);
    }

    /** ¿Ya llegó la hora de la cita? (no se registra atención ni inasistencia antes) */
    public function yaComenzo(): bool
    {
        return now()->gte($this->inicio());
    }

    public function horario(): BelongsTo
    {
        return $this->belongsTo(HorarioAtencion::class, 'horario_atencion_id');
    }

    /** Fecha y hora de inicio en la zona de la aplicación (America/La_Paz). */
    public function inicio(): Carbon
    {
        return Carbon::parse($this->fecha->toDateString().' '.substr($this->hora_inicio, 0, 5));
    }

    /** ¿Todavía se puede cancelar o reprogramar? (confirmada y faltan al menos 2 horas) */
    public function admiteCambios(): bool
    {
        return $this->estado === self::CONFIRMADA
            && now()->lte($this->inicio()->subHours(self::HORAS_LIMITE_CAMBIO));
    }

    public function scopeNoArchivadas(Builder $q): Builder
    {
        return $q->whereNull('archivado_en');
    }

    /** Citas que ocupan su franja (BR-002): solo las confirmadas. */
    public function scopeConfirmadas(Builder $q): Builder
    {
        return $q->where('estado', self::CONFIRMADA);
    }

    /** Confirmadas de hoy en adelante (para avisos al desactivar catálogos). */
    public function scopeConfirmadasFuturas(Builder $q): Builder
    {
        return $q->confirmadas()->whereDate('fecha', '>=', now()->toDateString());
    }
}
