<?php

use App\Http\Controllers\Acciones;
use App\Http\Controllers\Paginas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ruta de prueba de Sanctum (la creó install:api)
|--------------------------------------------------------------------------
| Sirve para comprobar que un token funciona: sin token responde 401.
*/
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
|--------------------------------------------------------------------------
| PÁGINAS: el puente de Spring pide aquí qué plantilla mostrar
|--------------------------------------------------------------------------
*/
Route::prefix('paginas')->group(function () {
    // L2 - Cuenta
    Route::get('login', [Paginas\CuentaController::class, 'login']);
    Route::get('registro', [Paginas\CuentaController::class, 'registro']);

    // Páginas que necesitan sesión: las agregan L4, L5, L6, L8, L9
    Route::middleware('auth:sanctum')->group(function () {
        //
    });
});

/*
|--------------------------------------------------------------------------
| ACCIONES: el puente de Spring envía aquí los formularios
|--------------------------------------------------------------------------
*/
Route::prefix('acciones')->group(function () {
    // L2 - Cuenta
    Route::post('login', [Acciones\CuentaController::class, 'login']);
    Route::post('registro', [Acciones\CuentaController::class, 'registro']);
    Route::post('logout', [Acciones\CuentaController::class, 'logout']);

    // Formularios que necesitan sesión: los agregan las siguientes tareas
    Route::middleware('auth:sanctum')->group(function () {
        //
    });
});