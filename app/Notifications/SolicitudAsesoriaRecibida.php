<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SolicitudAsesoriaRecibida extends Notification
{
    use Queueable;
    public $fecha;
    public $asesorado;
    public $materia;
    public $modalidad;
    /**
     * Create a new notification instance.
     */
    public function __construct($fecha, $asesorado, $materia, $modalidad)
{
    $this->fecha = $fecha;
    $this->asesorado = $asesorado;
    $this->materia = $materia;
    $this->modalidad = $modalidad;
}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Nueva solicitud de asesoria')
                    ->line("El alumno {$this->asesorado} ha solicitado una asesoria")
                    ->line("Materia: {$this->materia}")
                    ->line("Fecha: {$this->fecha}")
                    ->line("Modalidad: {$this->modalidad}")
                    ->line("Revisa tu panel para aceptarla.");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
