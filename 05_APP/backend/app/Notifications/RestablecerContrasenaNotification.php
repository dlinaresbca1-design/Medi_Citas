<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Correo con el enlace para restablecer la contraseña (FR-024, HU-024).
 * Se envía sin cola para poder informar si el servicio de correo falla
 * (CA-14). El enlace abre la pantalla del frontend.
 */
class RestablecerContrasenaNotification extends Notification
{
    public function __construct(#[\SensitiveParameter] public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = rtrim((string) config('app.frontend_url'), '/').'/restablecer-contrasena?'.http_build_query([
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $minutos = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('MediCita - Restablecer contraseña')
            ->greeting('Hola, '.$notifiable->nombres.':')
            ->line('Recibimos una solicitud para restablecer la contraseña de su cuenta de MediCita.')
            ->action('Restablecer contraseña', $url)
            ->line("El enlace vence en {$minutos} minutos y solo se puede usar una vez.")
            ->line('Si usted no hizo esta solicitud, ignore este correo: su contraseña no cambiará.')
            ->salutation('Atentamente, MediCita');
    }
}
