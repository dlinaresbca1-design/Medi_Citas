<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Médico (FR-008). Sus datos personales y de contacto son los del usuario
 * asociado. Un único centro (BR-004) y una especialidad.
 */
#[Fillable(['user_id', 'especialidad_id', 'centro_medico_id', 'estado'])]
class Medico extends Model
{
    protected $table = 'medicos';

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class);
    }

    public function centroMedico(): BelongsTo
    {
        return $this->belongsTo(CentroMedico::class);
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioAtencion::class);
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    /**
     * Médicos que se pueden ofrecer para nuevas reservas (HU-010 CA-07):
     * el médico, su especialidad, su centro y su cuenta están activos.
     */
    public function scopeReservables(Builder $q): Builder
    {
        return $q->where('estado', true)
            ->whereHas('especialidad', fn ($e) => $e->where('estado', true))
            ->whereHas('centroMedico', fn ($c) => $c->where('estado', true))
            ->whereHas('user', fn ($u) => $u->where('estado', true));
    }

    public function esReservable(): bool
    {
        return static::reservables()->whereKey($this->id)->exists();
    }

    public function nombreCompleto(): string
    {
        return trim(($this->user?->nombres ?? '').' '.($this->user?->apellidos ?? ''));
    }
}
