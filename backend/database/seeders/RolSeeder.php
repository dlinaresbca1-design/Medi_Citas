<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

/**
 * Los 5 roles del SRS (FR-002, BR-010).
 */
class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            Rol::ADMINISTRADOR => 'Gestiona usuarios, médicos, especialidades, horarios y centros (BR-005).',
            Rol::PERSONAL_ADMINISTRATIVO => 'Registra pacientes y asiste en la reserva y gestión de citas (BR-006).',
            Rol::MEDICO => 'Consulta su agenda y registra la atención de sus citas (BR-007).',
            Rol::CONTABILIDAD => 'Consulta y exporta reportes sin información clínica (BR-012, BR-013).',
            Rol::PACIENTE => 'Reserva, cancela, reprograma y consulta sus citas.',
        ];

        foreach ($roles as $nombre => $descripcion) {
            Rol::updateOrCreate(['nombre' => $nombre], ['descripcion' => $descripcion]);
        }
    }
}
