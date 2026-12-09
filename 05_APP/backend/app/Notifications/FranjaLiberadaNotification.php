<?php

namespace App\Notifications;

use App\Models\Cita;
use App\Models\ListaEspera;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Aviso de la lista de espera (RF-27): se liberó una franja con el médico y
 * en la fecha que el paciente esperaba. La reserva no es automática: la
 * franja es de quien reserve primero.
 */
class FranjaLiberadaNotification extends Notification
{
    public function __construct(public ListaEspera $inscripcion, public Cita $liberada) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = rtrim((string) config('app.frontend_url'), '/').'/reservar';

        return (new MailMessage)
            ->subject('MediCita - Se liberó una franja que estaba esperando')
            ->greeting('Hola, '.$this->inscripcion->paciente->nombres.':')
            ->line('Se liberó una franja con '.$this->liberada->medico?->nombreCompleto()
                .' el '.$this->liberada->fecha->format('d/m/Y').' a las '.substr($this->liberada->hora_inicio, 0, 5).'.')
            ->line('La franja no queda reservada a su nombre: es de quien la reserve primero.')
            ->action('Reservar ahora', $url)
            ->line('Si ya no necesita la cita, ignore este correo.')
            ->salutation('Atentamente, MediCita');
    }
}
