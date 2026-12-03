<?php

namespace App\Console\Commands;

use App\Services\ArchivadoService;
use Illuminate\Console\Command;

/** FR-025: archiva las citas con más de 1 año. Programado a diario en routes/console.php. */
class ArchivarCitasVencidas extends Command
{
    protected $signature = 'citas:archivar';

    protected $description = 'Archiva las citas (y su información clínica) con más de 1 año de antigüedad';

    public function handle(ArchivadoService $servicio): int
    {
        $cantidad = $servicio->archivar();
        $this->info("Citas archivadas: {$cantidad} (anteriores al {$servicio->fechaLimite()}).");

        return self::SUCCESS;
    }
}
