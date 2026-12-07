<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// L4: cada minuto revisa si hay recordatorios para enviar por correo
Schedule::command('recordatorios:enviar')->everyMinute();

// Borra de la base de datos los tokens que vencieron hace más de un día
Schedule::command('sanctum:prune-expired --hours=24')->daily();
