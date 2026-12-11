<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * RF-29 Feriados de Bolivia. Los feriados del DS 2750 se calculan en código
 * (FeriadoService); esta tabla guarda solo los cambios que decreta el
 * Gobierno cada año:
 *   - adicional: un día que también es feriado (por ejemplo, DS 5521:
 *     viernes 5 de junio de 2026);
 *   - anulado:   un día calculado que deja de ser feriado porque se trasladó
 *     (DS 5521: el 22 de enero de 2026 pasó al viernes 23).
 * No se eliminan registros (BR-008): se desactivan con estado = FALSE.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feriados', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('nombre', 150);
            $table->string('tipo', 20); // adicional | anulado
            $table->string('norma', 100)->nullable(); // decreto que lo dispone
            $table->boolean('estado')->default(true);
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->timestamps();
        });

        // Un solo cambio vigente por fecha.
        DB::statement('CREATE UNIQUE INDEX feriados_fecha_vigente_unique ON feriados (fecha) WHERE estado');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE feriados ADD CONSTRAINT feriados_tipo_check CHECK (tipo IN ('adicional', 'anulado'))");
        }

        // Gestión 2026 (DS 5521 de 15/01/2026).
        $ahora = now();
        $norma = 'DS 5521';
        DB::table('feriados')->insert([
            ['fecha' => '2026-01-02', 'nombre' => 'Año Nuevo (ampliación)', 'tipo' => 'adicional', 'norma' => 'Comunicado del Ministerio de Trabajo', 'estado' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['fecha' => '2026-01-22', 'nombre' => 'Día de la Creación del Estado Plurinacional (trasladado al 23/01)', 'tipo' => 'anulado', 'norma' => $norma, 'estado' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['fecha' => '2026-01-23', 'nombre' => 'Día de la Creación del Estado Plurinacional (traslado)', 'tipo' => 'adicional', 'norma' => $norma, 'estado' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['fecha' => '2026-06-05', 'nombre' => 'Feriado adicional de Corpus Christi', 'tipo' => 'adicional', 'norma' => $norma, 'estado' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['fecha' => '2026-08-07', 'nombre' => 'Feriado adicional de la Independencia', 'tipo' => 'adicional', 'norma' => $norma, 'estado' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('feriados');
    }
};
