<?php

namespace App\Services;

use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Altas y cambios de pacientes. Mantiene sincronizados los datos personales
 * de la ficha (pacientes) y de la cuenta (users) cuando el paciente tiene
 * cuenta, como pide database.sql.
 */
class PacienteService
{
    /**
     * Crea la ficha y, si se pasan $cuenta = [username, password], también la
     * cuenta con rol Paciente, en una sola transacción.
     */
    public function registrar(array $datos, ?array $cuenta = null): Paciente
    {
        return DB::transaction(function () use ($datos, $cuenta) {
            $paciente = new Paciente($this->soloFicha($datos));

            if ($cuenta !== null) {
                $paciente->user_id = $this->crearCuenta($paciente, $cuenta)->id;
            }

            $paciente->save();

            return $paciente->load('user');
        });
    }

    /** Crea la cuenta de un paciente ya registrado sin cuenta (HU-005). */
    public function crearCuentaPara(Paciente $paciente, array $cuenta): Paciente
    {
        return DB::transaction(function () use ($paciente, $cuenta) {
            if (! empty($cuenta['correo'])) {
                $paciente->correo = $cuenta['correo'];
            }
            $paciente->user_id = $this->crearCuenta($paciente, $cuenta)->id;
            $paciente->save();

            return $paciente->load('user');
        });
    }

    public function actualizar(Paciente $paciente, array $datos): Paciente
    {
        return DB::transaction(function () use ($paciente, $datos) {
            $paciente->fill($this->soloFicha($datos))->save();

            if ($paciente->user !== null) {
                $paciente->user->fill([
                    'nombres' => $paciente->nombres,
                    'apellidos' => $paciente->apellidos,
                    'email' => $paciente->correo ?? $paciente->user->email,
                    'telefono' => $paciente->telefono,
                ])->save();
            }

            return $paciente->load('user');
        });
    }

    private function crearCuenta(Paciente $paciente, array $cuenta): User
    {
        return User::create([
            'rol_id' => Rol::where('nombre', Rol::PACIENTE)->value('id'),
            'nombres' => $paciente->nombres,
            'apellidos' => $paciente->apellidos,
            'email' => $paciente->correo,
            'telefono' => $paciente->telefono,
            'username' => $cuenta['username'],
            'password' => $cuenta['password'],
            'estado' => true,
        ]);
    }

    private function soloFicha(array $datos): array
    {
        return array_intersect_key($datos, array_flip([
            'documento_identidad', 'nombres', 'apellidos', 'correo', 'telefono',
        ]));
    }

    /** Datos que se devuelven al frontend: solo personales y de contacto (BR-006). */
    public static function datos(Paciente $p): array
    {
        return [
            'id' => $p->id,
            'documento_identidad' => $p->documento_identidad,
            'nombres' => $p->nombres,
            'apellidos' => $p->apellidos,
            'correo' => $p->correo,
            'telefono' => $p->telefono,
            'tiene_cuenta' => $p->tieneCuenta(),
            'username' => $p->user?->username,
            'estado' => $p->estado,
            'creado' => $p->created_at?->toIso8601String(),
        ];
    }
}
