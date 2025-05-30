<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AsesoriaCancelada extends Notification
{
    use Queueable;
     protected $asesoria;

    /**
     * Create a new notification instance.
     */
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



    public function toMail($notifiable){

         return (new MailMessage)
        ->subject('Asesoría cancelada')
        ->greeting('Hola ' . $notifiable->name)
        ->line('Una asesoría fue cancelada por la otra parte.')
        ->action('Ver asesorías', url('/asesorias')) // puedes ajustar esta URL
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
        'mensaje' => 'La asesoría fue cancelada por la otra parte.',
        'asesoria_id' => $this->asesoria->id
    ];
}

}
