<?php

namespace Database\Seeders;

use App\Models\CentroMedico;
use App\Models\Especialidad;
use App\Models\HorarioAtencion;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba con los nombres de los escenarios BDD.
 * Solo para desarrollo: php artisan db:seed --class=UsuariosPruebaSeeder
 *
 * - Un usuario por rol interno (contraseña ClavePrueba#2027).
 * - Paciente con cuenta: jperez (Juan Pérez).
 * - Paciente sin cuenta, registrado en ventanilla: Pedro Luna.
 * - Catálogos: Centro Sur, Centro Norte, Pediatría, Cardiología.
 * - Médico Luis Paz (lpaz): Pediatría en Centro Sur, lunes a viernes 08:00-12:00.
 */
class UsuariosPruebaSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('UsuariosPruebaSeeder no se ejecuta en producción.');

            return;
        }

        $usuarios = [
            ['mgarcia', 'María', 'García', Rol::PERSONAL_ADMINISTRATIVO],
            ['lpaz', 'Luis', 'Paz', Rol::MEDICO],
            ['crios', 'Carla', 'Ríos', Rol::CONTABILIDAD],
            ['jperez', 'Juan', 'Pérez', Rol::PACIENTE],
        ];

        foreach ($usuarios as [$username, $nombres, $apellidos, $rol]) {
            $user = User::updateOrCreate(
                ['username' => $username],
                [
                    'rol_id' => Rol::where('nombre', $rol)->firstOrFail()->id,
                    'nombres' => $nombres,
                    'apellidos' => $apellidos,
                    'email' => $username.'@medicita.local',
                    'password' => 'ClavePrueba#2027',
                    'estado' => true,
                ]
            );

            if ($rol === Rol::PACIENTE) {
                Paciente::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'documento_identidad' => '5555555',
                        'nombres' => $nombres,
                        'apellidos' => $apellidos,
                        'correo' => $user->email,
                        'telefono' => '71111111',
                    ]
                );
            }
        }

        Paciente::updateOrCreate(
            ['documento_identidad' => '7654321'],
            ['nombres' => 'Pedro', 'apellidos' => 'Luna', 'telefono' => '73333333', 'user_id' => null]
        );

        $sur = CentroMedico::updateOrCreate(['nombre' => 'Centro Sur'], ['direccion' => 'Av. Blanco Galindo 123', 'telefono' => '4400000', 'estado' => true]);
        CentroMedico::updateOrCreate(['nombre' => 'Centro Norte'], ['direccion' => 'Av. América 456', 'telefono' => '4411111', 'estado' => true]);
        $pediatria = Especialidad::updateOrCreate(['nombre' => 'Pediatría'], ['descripcion' => 'Atención infantil', 'estado' => true]);
        Especialidad::updateOrCreate(['nombre' => 'Cardiología'], ['descripcion' => 'Corazón y sistema circulatorio', 'estado' => true]);

        $lpaz = Medico::updateOrCreate(
            ['user_id' => User::where('username', 'lpaz')->value('id')],
            ['especialidad_id' => $pediatria->id, 'centro_medico_id' => $sur->id, 'estado' => true]
        );

        if (! $lpaz->horarios()->exists()) {
            foreach (range(1, 5) as $dia) {
                HorarioAtencion::create([
                    'medico_id' => $lpaz->id, 'dia_semana' => $dia,
                    'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'duracion_franja_minutos' => 30, 'estado' => true,
                ]);
            }
        }
    }
}
