<?php

namespace App\Console\Commands;

use App\Models\Cita;
use App\Notifications\RecordatorioCitaNotification;
use App\Services\ListaEsperaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

/**
 * RF-26 Recordatorio de cita: envía un correo a cada paciente con una cita
 * confirmada para mañana. Se programa a diario (routes/console.php).
 * Cada cita recibe un solo recordatorio (citas.recordatorio_enviado_en), así
 * que volver a ejecutar el comando no repite correos. Los pacientes sin
 * correo se cuentan y se omiten.
 */
class EnviarRecordatoriosCitas extends Command
{
    protected $signature = 'citas:recordar {--fecha= : Fecha de las citas (AAAA-MM-DD); por defecto, mañana}';

    protected $description = 'Envía el recordatorio por correo de las citas confirmadas del día siguiente (RF-26)';

    public function handle(): int
    {
        $fecha = $this->option('fecha') ?: now()->addDay()->toDateString();

        $citas = Cita::with(['paciente.user', 'medico.user', 'especialidad', 'centroMedico'])
            ->confirmadas()
            ->noArchivadas()
            ->whereNull('recordatorio_enviado_en')
            ->whereDate('fecha', $fecha)
            ->orderBy('hora_inicio')
            ->get();

        $enviados = $sinCorreo = $fallidos = 0;

        foreach ($citas as $cita) {
            $correo = ListaEsperaService::correoDe($cita->paciente);
            if ($correo === null) {
                $sinCorreo++;

                continue;
            }

            try {
                Notification::route('mail', $correo)->notify(new RecordatorioCitaNotification($cita));
                $cita->forceFill(['recordatorio_enviado_en' => now()])->save();
                $enviados++;
            } catch (\Throwable $e) {
                $fallidos++; // se reintentará en la próxima ejecución
                Log::warning('No se pudo enviar el recordatorio de cita.', ['cita_id' => $cita->id, 'error' => $e->getMessage()]);
            }
        }

        $this->info("Recordatorios del {$fecha}: {$enviados} enviados, {$sinCorreo} sin correo, {$fallidos} fallidos.");

        return self::SUCCESS;
    }
}
