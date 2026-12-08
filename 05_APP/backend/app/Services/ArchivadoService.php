<?php

namespace App\Services;

use App\Models\Cita;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Archivado de registros vencidos (FR-025, HU-025, BR-008).
 *
 * Mecanismo (S-07): se marca citas.archivado_en. La cita y su información
 * clínica (atenciones, versiones) no se mueven, no se alteran y no se
 * eliminan; quedan fuera de todas las consultas y reportes porque estos
 * filtran archivado_en IS NULL. Se conservan 10 años desde la fecha de la cita.
 *
 * Una sola sentencia UPDATE dentro de una transacción: o se archivan todas
 * las vencidas o ninguna (atómico). Solo toca filas no archivadas, así que
 * repetirlo no cambia nada (idempotente).
 */
class ArchivadoService
{
    /** Fecha límite: se archivan las citas anteriores a hoy menos 1 año ("más de 1 año"). */
    public function fechaLimite(): string
    {
        return now()->subYear()->toDateString();
    }

    public function archivar(): int
    {
        $limite = $this->fechaLimite();

        $cantidad = DB::transaction(fn () => Cita::query()
            ->whereNull('archivado_en')
            ->whereDate('fecha', '<', $limite)
            ->update(['archivado_en' => now()]));

        Log::info('Archivado de citas vencidas', ['fecha_limite' => $limite, 'archivadas' => $cantidad]);

        return $cantidad;
    }
}
