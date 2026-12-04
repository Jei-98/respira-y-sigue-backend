<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
                // L3: correo de recuperación en español, con el enlace a la página de Spring
        ResetPassword::toMailUsing(function ($usuario, string $token) {
            $url = config('app.frontend_url').'/restablecer?token='.$token.'&email='.urlencode($usuario->email);

            return (new MailMessage)
                ->subject('Recupera tu contraseña - Respira y Sigue')
                ->greeting('¡Hola, '.$usuario->name.'!')
                ->line('Recibimos una solicitud para cambiar la contraseña de tu cuenta.')
                ->action('Cambiar mi contraseña', $url)
                ->line('Este enlace vence en 60 minutos.')
                ->line('Si no pediste este cambio, puedes ignorar este correo.')
                ->salutation('Con cariño, el equipo de Respira y Sigue 💙');
        });
    }
}
