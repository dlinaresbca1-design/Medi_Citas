<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Models\User;
use Database\Seeders\RolSeeder;

trait CreaUsuarios
{
    protected function sembrarRoles(): void
    {
        $this->seed(RolSeeder::class);
    }

    protected function rolId(string $nombre): int
    {
        return Rol::where('nombre', $nombre)->value('id');
    }

    protected function crearUsuario(string $rol, array $datos = []): User
    {
        return User::factory()->create([
            'rol_id' => $this->rolId($rol),
            'password' => 'ClavePrueba#2027',
            ...$datos,
        ]);
    }
}
