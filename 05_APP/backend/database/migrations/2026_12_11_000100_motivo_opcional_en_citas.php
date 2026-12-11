<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * El motivo de la consulta deja de ser obligatorio: el paciente reserva sin
 * escribirlo (cambio pedido el 11/12/2026; HU-011 RN-07). El Personal
 * administrativo puede seguir registrándolo en la reserva asistida.
 *
 * En PostgreSQL basta con quitar el NOT NULL: no se toca ninguna otra
 * restricción. En SQLite (solo pruebas) Laravel reconstruye la tabla y
 * recrea los índices sin su condición WHERE, así que el índice parcial de
 * BR-001 se vuelve a crear a mano.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE citas ALTER COLUMN motivo DROP NOT NULL');

            return;
        }

        Schema::table('citas', function (Blueprint $table) {
            $table->text('motivo')->nullable()->change();
        });
        $this->recrearIndiceBr001();
    }

    public function down(): void
    {
        DB::table('citas')->whereNull('motivo')->update(['motivo' => '']);

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE citas ALTER COLUMN motivo SET NOT NULL');

            return;
        }

        Schema::table('citas', function (Blueprint $table) {
            $table->text('motivo')->nullable(false)->change();
        });
        $this->recrearIndiceBr001();
    }

    private function recrearIndiceBr001(): void
    {
        DB::statement('DROP INDEX IF EXISTS citas_paciente_fecha_confirmada_unique');
        DB::statement("CREATE UNIQUE INDEX citas_paciente_fecha_confirmada_unique
            ON citas (paciente_id, fecha) WHERE estado = 'confirmada'");
    }
};
