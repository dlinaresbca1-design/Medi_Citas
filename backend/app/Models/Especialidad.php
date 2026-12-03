<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Especialidad (FR-007). Se desactiva, no se elimina (BR-008). */
#[Fillable(['nombre', 'descripcion', 'estado'])]
class Especialidad extends Model
{
    protected $table = 'especialidades';

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function medicos(): HasMany
    {
        return $this->hasMany(Medico::class);
    }

    public function scopeActivas(Builder $q): Builder
    {
        return $q->where('estado', true);
    }
}
