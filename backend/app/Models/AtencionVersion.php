<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Registro anterior de una atención, guardado antes de cada corrección (FR-018, NFR-007). Solo inserción. */
#[Fillable(['atencion_id', 'version', 'diagnostico', 'receta', 'indicaciones', 'examenes_solicitados', 'requiere_proxima_visita', 'user_id', 'created_at'])]
class AtencionVersion extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'atencion_versiones';

    protected function casts(): array
    {
        return ['requiere_proxima_visita' => 'boolean', 'version' => 'integer'];
    }

    public function registradaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
