<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Centro médico (FR-006). Se desactiva, no se elimina (BR-008). */
#[Fillable(['nombre', 'direccion', 'telefono', 'estado'])]
class CentroMedico extends Model
{
    protected $table = 'centros_medicos';

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function medicos(): HasMany
    {
        return $this->hasMany(Medico::class);
    }

    public function scopeActivos(Builder $q): Builder
    {
        return $q->where('estado', true);
    }
}
