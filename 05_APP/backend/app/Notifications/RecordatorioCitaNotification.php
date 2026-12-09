<?php

namespace App\Notifications;

use App\Models\Cita;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Recordatorio de cita (RF-26): correo al paciente el día anterior a su cita
 * confirmada. Lo envía el comando citas:recordar. Incluye solo datos de la
 * reserva, nunca información clínica (BR-011).
 */
class RecordatorioCitaNotification extends Notification
{
    public function __construct(public Cita $cita) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $c = $this->cita;
        $centro = $c->centroMedico;
        $url = rtrim((string) config('app.frontend_url'), '/').'/mis-citas';

        $mensaje = (new MailMessage)
            ->subject('MediCita - Recordatorio de su cita de mañana')
            ->greeting('Hola, '.$c->paciente->nombres.':')
            ->line('Le recordamos su cita médica de mañana:')
            ->line('**Fecha:** '.$c->fecha->format('d/m/Y').' · **Hora:** '.substr($c->hora_inicio, 0, 5))
            ->line('**Médico:** '.$c->medico?->nombreCompleto().' ('.$c->especialidad?->nombre.')')
            ->line('**Centro:** '.$centro?->nombre.($centro?->direccion ? ' — '.$centro->direccion : ''));

        return $mensaje
            ->line('Si no puede asistir, cancele o reprograme la cita hasta '.Cita::HORAS_LIMITE_CAMBIO.' horas antes, así la franja queda libre para otro paciente.')
            ->action('Ver mis citas', $url)
            ->salutation('Atentamente, MediCita');
    }
}
