<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AsesoriaConfirmada extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
   protected $asesoria;

public function __construct($asesoria)
{
    $this->asesoria = $asesoria;
}


    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database','mail'];
    }

    /**
     * Get the mail representation of the notification.
     */


public function toMail($notifiable)
{
    return (new MailMessage)
        ->subject('Asesoría Confirmada')
        ->greeting('Hola ' . $notifiable->name)
        ->line('Tu asesor ha confirmado la asesoría.')
        ->action('Ver detalles', url('/asesorias'))
        ->line('Gracias por usar nuestra plataforma.');
}


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable)
{
    return [
        'mensaje' => 'Tu asesor ha confirmado la asesoría.',
        'asesoria_id' => $this->asesoria->id
    ];
}

}
