<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Mejoras v1.3 del PRD (revisión del segundo parcial):
 *   - RF-26 Recordatorio de cita: citas.recordatorio_enviado_en evita enviar
 *     dos veces el correo del día anterior.
 *   - RF-27 Lista de espera: un paciente se anota para un médico y una fecha
 *     sin franjas libres; se le avisa por correo cuando una cita se cancela o
 *     se reprograma y la franja queda libre.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->timestamp('recordatorio_enviado_en', 0)->nullable()->after('archivado_en');
        });

        Schema::create('lista_espera', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('medico_id')->constrained('medicos')->restrictOnDelete()->restrictOnUpdate();
            $table->date('fecha');
            $table->string('estado', 20)->default('activa'); // activa | avisada | reservada | retirada
            $table->timestamp('avisado_en', 0)->nullable();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate(); // quién la registró
            $table->timestamps();

            $table->index(['medico_id', 'fecha', 'estado']);
            $table->index(['paciente_id', 'fecha']);
        });

        // Una sola inscripción vigente (activa o avisada) por paciente, médico y fecha.
        DB::statement("CREATE UNIQUE INDEX lista_espera_vigente_unique
            ON lista_espera (paciente_id, medico_id, fecha) WHERE estado IN ('activa', 'avisada')");

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE lista_espera ADD CONSTRAINT lista_espera_estado_check
                CHECK (estado IN ('activa', 'avisada', 'reservada', 'retirada'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lista_espera');

        Schema::table('citas', function (Blueprint $table) {
            $table->dropColumn('recordatorio_enviado_en');
        });
    }
};
