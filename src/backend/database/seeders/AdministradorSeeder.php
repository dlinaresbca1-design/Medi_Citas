<?php

namespace Database\Seeders;

use App\Http\Requests\GuardarUsuarioRequest;
use App\Models\Rol;
use App\Models\User;
use Closure;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

/**
 * Administrador inicial creado al instalar (SRS 6.2, HU-001 y HU-003).
 * Sus datos salen de las variables ADMIN_* del .env (config/administrador.php)
 * y cumplen las mismas reglas que cualquier usuario interno (RNF-03).
 *
 * Si ya hay un Administrador, activo o no, no hace nada: volver a sembrar
 * nunca cambia ni reactiva una cuenta existente.
 */
class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdministrador = Rol::where('nombre', Rol::ADMINISTRADOR)->firstOrFail();

        if (User::where('rol_id', $rolAdministrador->id)->exists()) {
            $this->command?->info('Ya existe un Administrador: no se crea ni se modifica ninguna cuenta.');

            return;
        }

        $datos = ['rol_id' => $rolAdministrador->id];
        foreach (['username', 'nombres', 'apellidos', 'email', 'password'] as $campo) {
            $valor = config("administrador.$campo");
            $datos[$campo] = is_string($valor) && $campo !== 'password' ? trim($valor) : $valor;
        }

        $solicitud = new GuardarUsuarioRequest;
        $reglas = $solicitud->rules();
        // El cast 'hashed' guarda tal cual un valor que ya es un hash: la política no vería la contraseña real.
        $reglas['password'][] = function (string $attribute, mixed $value, Closure $fail) {
            if (is_string($value) && Hash::isHashed($value)) {
                $fail('El campo :attribute debe ser la contraseña en texto, no un hash.');
            }
        };
        $validador = Validator::make($datos, $reglas, $solicitud->messages(), $solicitud->attributes());

        if ($validador->fails()) {
            // Los mensajes nombran el campo, nunca el valor recibido.
            throw new RuntimeException(
                'No se creó el Administrador inicial. Revise las variables ADMIN_* del archivo .env: '
                .implode(' ', array_unique($validador->errors()->all()))
            );
        }

        User::create([...$datos, 'estado' => true]); // el cast 'hashed' del modelo guarda solo el hash
    }
}
