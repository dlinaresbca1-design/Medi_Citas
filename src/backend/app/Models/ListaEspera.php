<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Inscripción en la lista de espera (RF-27): el paciente quiere una cita con
 * un médico en una fecha sin franjas libres. Estados:
 *   activa    -> esperando que se libere una franja;
 *   avisada   -> se liberó una franja y se le avisó (la reserva no es automática);
 *   reservada -> el paciente ya reservó con ese médico ese día;
 *   retirada  -> el paciente salió de la lista. No se elimina (BR-008).
 */
#[Fillable(['paciente_id', 'medico_id', 'fecha', 'estado', 'avisado_en', 'user_id'])]
class ListaEspera extends Model
{
    public const ACTIVA = 'activa';

    public const AVISADA = 'avisada';

    public const RESERVADA = 'reservada';

    public const RETIRADA = 'retirada';

    public const ESTADOS = [
        self::ACTIVA => 'En espera',
        self::AVISADA => 'Avisado: hay una franja libre',
        self::RESERVADA => 'Cita reservada',
        self::RETIRADA => 'Retirado de la lista',
    ];

    protected $table = 'lista_espera';

    protected function casts(): array
    {
        return [
            'fecha' => 'date:Y-m-d',
            'avisado_en' => 'datetime',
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

    /** Inscripciones que siguen vigentes: activas o ya avisadas. */
    public function scopeVigentes(Builder $q): Builder
    {
        return $q->whereIn('estado', [self::ACTIVA, self::AVISADA]);
    }
}
