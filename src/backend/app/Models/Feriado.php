<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Cambio decretado al calendario de feriados (RF-29): un feriado adicional o
 * la anulación de un feriado calculado (por traslado). Los feriados del
 * DS 2750 no se guardan: los calcula App\Services\FeriadoService.
 */
#[Fillable(['fecha', 'nombre', 'tipo', 'norma', 'estado', 'user_id'])]
class Feriado extends Model
{
    public const ADICIONAL = 'adicional';

    public const ANULADO = 'anulado';

    protected function casts(): array
    {
        return [
            'fecha' => 'date:Y-m-d',
            'estado' => 'boolean',
        ];
    }

    public function scopeVigentes(Builder $q): Builder
    {
        return $q->where('estado', true);
    }
}
