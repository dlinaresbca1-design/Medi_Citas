<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Información clínica (FR-018, BR-007, BR-011, NFR-007), según ER BD/database.sql:
 *   atenciones          -> registro vigente de una cita (1:0..1 con citas)
 *   atencion_versiones  -> registros anteriores, copiados antes de cada corrección
 * Nada se elimina (BR-008); al archivar la cita, su atención queda archivada con ella.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atenciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cita_id')->unique()->constrained('citas')->restrictOnDelete()->restrictOnUpdate();
            $table->text('diagnostico');
            $table->text('receta')->nullable();
            $table->text('indicaciones')->nullable();
            $table->text('examenes_solicitados')->nullable();
            $table->boolean('requiere_proxima_visita')->default(false);
            $table->foreignId('user_id')->index()->constrained('users')->restrictOnDelete()->restrictOnUpdate(); // último que registró o corrigió
            $table->timestamps();
        });

        Schema::create('atencion_versiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atencion_id')->constrained('atenciones')->restrictOnDelete()->restrictOnUpdate();
            $table->smallInteger('version');
            $table->text('diagnostico');
            $table->text('receta')->nullable();
            $table->text('indicaciones')->nullable();
            $table->text('examenes_solicitados')->nullable();
            $table->boolean('requiere_proxima_visita');
            $table->foreignId('user_id')->index()->constrained('users')->restrictOnDelete()->restrictOnUpdate(); // quién registró esa versión
            $table->timestamp('created_at', 0)->nullable(); // cuándo se registró esa versión

            $table->unique(['atencion_id', 'version']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE atencion_versiones ADD CONSTRAINT atencion_versiones_version_check CHECK (version > 0)');
            DB::statement('CREATE INDEX IF NOT EXISTS citas_no_archivadas_fecha_index ON citas (fecha) WHERE archivado_en IS NULL');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('atencion_versiones');
        Schema::dropIfExists('atenciones');
    }
};
