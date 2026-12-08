<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Catálogos y disponibilidad (FR-006 a FR-009), según ER BD/database.sql:
 * centros_medicos, especialidades, medicos y horarios_atencion.
 * Ninguna fila se elimina: se desactiva con estado = false (BR-008).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centros_medicos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150)->unique();
            $table->string('direccion', 255)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });

        Schema::create('especialidades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });

        // Datos personales y de contacto: los del usuario asociado (user_id).
        // BR-004: un único centro -> una sola columna centro_medico_id.
        Schema::create('medicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('especialidad_id')->constrained('especialidades')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('centro_medico_id')->constrained('centros_medicos')->restrictOnDelete()->restrictOnUpdate();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });

        // Horario semanal recurrente (S-04: dia_semana 1 = lunes ... 7 = domingo).
        Schema::create('horarios_atencion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medico_id')->constrained('medicos')->restrictOnDelete()->restrictOnUpdate();
            $table->smallInteger('dia_semana');
            $table->time('hora_inicio', 0);
            $table->time('hora_fin', 0);
            $table->smallInteger('duracion_franja_minutos')->default(30);
            $table->boolean('estado')->default(true);
            $table->timestamps();

            $table->index(['medico_id', 'dia_semana']);
        });

        if (DB::getDriverName() === 'pgsql') {
            // Las mismas restricciones de database.sql: la base de datos también
            // impide horarios inválidos o solapados (HU-009 RN-02, RN-06).
            DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
            DB::statement('ALTER TABLE horarios_atencion
                ADD CONSTRAINT horarios_atencion_dia_semana_check CHECK (dia_semana BETWEEN 1 AND 7),
                ADD CONSTRAINT horarios_atencion_horas_check CHECK (hora_fin > hora_inicio),
                ADD CONSTRAINT horarios_atencion_duracion_franja_check
                    CHECK (duracion_franja_minutos > 0
                           AND make_interval(mins => duracion_franja_minutos) <= (hora_fin - hora_inicio)),
                ADD CONSTRAINT horarios_atencion_sin_solape_excl
                    EXCLUDE USING gist (
                        medico_id  WITH =,
                        dia_semana WITH =,
                        tsrange(DATE \'2000-01-01\' + hora_inicio, DATE \'2000-01-01\' + hora_fin, \'[)\') WITH &&
                    ) WHERE (estado)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios_atencion');
        Schema::dropIfExists('medicos');
        Schema::dropIfExists('especialidades');
        Schema::dropIfExists('centros_medicos');
    }
};
