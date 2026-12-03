<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Administrador inicial creado al instalar (SRS 6.2, HU-001 y HU-003).
 * Cambia el correo y los nombres por los reales antes de producción.
 */
class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdministrador = Rol::where('nombre', Rol::ADMINISTRADOR)->firstOrFail();

        User::updateOrCreate(
            ['username' => 'dlinares'],
            [
                'rol_id' => $rolAdministrador->id,
                'nombres' => 'D.',
                'apellidos' => 'Linares',
                'email' => 'dlinares@medicita.local',
                'password' => 'CONTRASENA-ELIMINADA', // el cast 'hashed' del modelo guarda solo el hash
                'estado' => true,
            ]
        );
    }
}
