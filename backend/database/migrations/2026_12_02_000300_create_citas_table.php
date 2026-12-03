<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * citas — según ER BD/database.sql. Se crea en el módulo de catálogos porque
 * la consulta de disponibilidad (HU-010) necesita saber qué franjas están
 * ocupadas; la reserva y gestión de citas llega con el módulo Citas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('medico_id')->constrained('medicos')->restrictOnDelete()->restrictOnUpdate();
            // Dato histórico: la especialidad y el centro de la cita no cambian
            // aunque cambie el médico (reportes FR-021/FR-022).
            $table->foreignId('especialidad_id')->constrained('especialidades')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('centro_medico_id')->constrained('centros_medicos')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('horario_atencion_id')->constrained('horarios_atencion')->restrictOnDelete()->restrictOnUpdate();
            $table->date('fecha');
            $table->time('hora_inicio', 0);
            $table->time('hora_fin', 0);
            $table->text('motivo');
            $table->string('estado', 20)->default('confirmada');
            $table->foreignId('cita_original_id')->nullable()->unique()->constrained('citas')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate(); // quién la registró (S-10)
            $table->timestamp('archivado_en', 0)->nullable(); // FR-025 (S-07)
            $table->timestamps();

            $table->index(['medico_id', 'fecha']);
            $table->index(['paciente_id', 'fecha']);
        });

        // BR-001: una sola cita confirmada por paciente y día (índice parcial;
        // funciona en PostgreSQL y en SQLite).
        DB::statement("CREATE UNIQUE INDEX citas_paciente_fecha_confirmada_unique
            ON citas (paciente_id, fecha) WHERE estado = 'confirmada'");

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE citas
                ADD CONSTRAINT citas_estado_check
                    CHECK (estado IN ('confirmada', 'atendida', 'cancelada', 'no_asistio', 'reprogramada')),
                ADD CONSTRAINT citas_horas_check CHECK (hora_fin > hora_inicio),
                ADD CONSTRAINT citas_cita_original_distinta_check
                    CHECK (cita_original_id IS NULL OR cita_original_id <> id),
                ADD CONSTRAINT citas_medico_sin_solape_excl
                    EXCLUDE USING gist (
                        medico_id WITH =,
                        tsrange(fecha + hora_inicio, fecha + hora_fin, '[)') WITH &&
                    ) WHERE (estado = 'confirmada')");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
