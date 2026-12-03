<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Información clínica vigente de una cita atendida (FR-018).
 * Solo la ve el médico asignado a la cita (BR-011): nunca se incluye en las
 * respuestas para pacientes, personal, Administrador ni Contabilidad.
 */
#[Fillable(['cita_id', 'diagnostico', 'receta', 'indicaciones', 'examenes_solicitados', 'requiere_proxima_visita', 'user_id'])]
class Atencion extends Model
{
    public const CAMPOS_CLINICOS = ['diagnostico', 'receta', 'indicaciones', 'examenes_solicitados', 'requiere_proxima_visita'];

    protected $table = 'atenciones';

    protected function casts(): array
    {
        return ['requiere_proxima_visita' => 'boolean'];
    }

    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class);
    }

    public function registradaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function versiones(): HasMany
    {
        return $this->hasMany(AtencionVersion::class)->orderByDesc('version');
    }
}
