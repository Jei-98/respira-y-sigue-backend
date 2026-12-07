<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas web
|--------------------------------------------------------------------------
| Las páginas ahora las muestra Spring Boot (puerto 8080) a través del puente.
| Laravel solo responde en /api. Si alguien abre localhost:8000 en el
| navegador, lo mandamos a la app de verdad.
*/
Route::get('/', function () {
    return redirect()->away(config('app.frontend_url'));
});
