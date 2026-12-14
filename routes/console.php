<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ADMIN: volver administrador a un usuario que ya existe
// Uso: docker compose exec backend php artisan admin:asignar correo@ejemplo.com
Artisan::command('admin:asignar {email}', function (string $email) {
    $usuario = \App\Models\User::where('email', $email)->first();
    if (! $usuario) {
        $this->error("No existe un usuario con el correo {$email}.");

        return 1;
    }
    $usuario->forceFill(['es_admin' => true])->save();
    $this->info("Listo: {$usuario->name} ({$email}) ahora es administrador.");

    return 0;
})->purpose('Vuelve administrador a un usuario existente');

// L4: cada minuto revisa si hay recordatorios para enviar por correo
Schedule::command('recordatorios:enviar')->everyMinute();

// Borra de la base de datos los tokens que vencieron hace más de un día
Schedule::command('sanctum:prune-expired --hours=24')->daily();
