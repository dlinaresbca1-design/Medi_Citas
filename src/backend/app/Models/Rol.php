<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Catálogo de roles (RF-02, BR-010).
 */
#[Fillable(['nombre', 'descripcion'])]
class Rol extends Model
{
    public const ADMINISTRADOR = 'Administrador';

    public const PERSONAL_ADMINISTRATIVO = 'Personal administrativo';

    public const MEDICO = 'Médico';

    public const CONTABILIDAD = 'Contabilidad';

    public const PACIENTE = 'Paciente';

    protected $table = 'roles';

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'rol_id');
    }
}
