<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // H1 (calidad): límite de intentos de inicio de sesión.
        // OJO: todas las peticiones llegan desde el contenedor de Spring, así que la IP
        // es la misma para todos. Por eso el límite se cuenta POR CORREO (y por IP),
        // para que un atacante no bloquee a todos los usuarios a la vez.
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)
                ->by(mb_strtolower((string) $request->input('email')).'|'.$request->ip())
                ->response(fn () => $this->demasiadosIntentos(
                    'Hiciste demasiados intentos. Espera un minuto y vuelve a intentarlo.'
                ));
        });

        // Evita que alguien llene de correos de recuperación la bandeja de otra persona.
        RateLimiter::for('correos', function (Request $request) {
            return Limit::perMinute(3)
                ->by(mb_strtolower((string) $request->input('email')).'|'.$request->ip())
                ->response(fn () => $this->demasiadosIntentos(
                    'Ya te enviamos varios correos. Espera un minuto antes de pedir otro.'
                ));
        });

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

    // Se responde como error de validación (422) para que el puente de Spring
    // vuelva al formulario y muestre el mensaje, igual que cualquier otro error.
    private function demasiadosIntentos(string $mensaje)
    {
        return response()->json([
            'message' => $mensaje,
            'errors' => ['email' => [$mensaje]],
        ], 422);
    }
}
