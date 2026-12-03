<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * pacientes — Datos del paciente (FR-004, FR-005), según ER BD/database.sql.
 * El paciente puede no tener cuenta (S-03): user_id anulable y único.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->string('documento_identidad', 20)->unique();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('correo', 150)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->boolean('estado')->default(true); // BR-008: no se elimina
            $table->timestamps();

            $table->index(['apellidos', 'nombres']); // búsqueda por nombre (FR-005)
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("COMMENT ON TABLE pacientes IS 'Pacientes con o sin cuenta (FR-004, FR-005). Documento de identidad único.'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
