<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use App\Models\Asesores;
use App\Models\Asesorados;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistroExitoso extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
    public function toMail($notifiable)
{
    $mensaje = new MailMessage;

    $mensaje->subject('¡Bienvenido a la Plataforma de Asesorías!')
            ->greeting('Hola ' . $notifiable->name . ' 👋');

    // Verificamos si está en la tabla asesores
    if (Asesores::where('NoCuenta', $notifiable->Usuario)->exists()) {
        $mensaje->line('Tu cuenta como *asesor* ha sido creada exitosamente.')
                ->line('Ya puedes ingresar, agregar tu disponibilidad y materias.')
                ->action('Configurar perfil de asesor', url('/login'));
    }
    // Si no, asumimos que es asesorado
    else {
        $mensaje->line('Tu cuenta como *asesorado* ha sido creada exitosamente.')
                ->line('Ya puedes ingresar y comenzar a solicitar asesorías.')
                ->action('Buscar asesorías', url('/login'));
    }

    $mensaje->line('¡Gracias por unirte a la comunidad académica!');

    return $mensaje;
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
