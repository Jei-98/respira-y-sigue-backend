<?php

use App\Http\Controllers\Acciones;
use App\Http\Controllers\Paginas;
use App\Http\Controllers\ReporteController;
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
    Route::get('inicio', [Paginas\InicioController::class, 'inicio']);

    // L3 - Recuperar contraseña
    Route::get('olvide-contrasena', [Paginas\CuentaController::class, 'olvide']);
    Route::get('restablecer', [Paginas\CuentaController::class, 'restablecer']);
     // L10 - Ayuda (pública)
    Route::get('ayuda', [Paginas\AyudaController::class, 'index']);

    // Páginas que necesitan sesión: las agregan L4, L5, L6, L8, L9
    Route::middleware('auth:sanctum')->group(function () {
        //L4 - Recordatorios
        Route::get('recordatorios', [Paginas\RecordatoriosController::class, 'index']);
                // L5 - Panel y perfil
        Route::get('dashboard', [Paginas\DashboardController::class, 'show']);
        Route::get('perfil', [Paginas\PerfilController::class, 'show']);
                // L6 - Test emocional
        Route::get('test-emocional', [Paginas\TestController::class, 'show']);
        Route::get('test-emocional/resultado/{test}', [Paginas\TestController::class, 'resultado']);
                // L8 - Ejercicios
        Route::get('ejercicios', [Paginas\EjerciciosController::class, 'index']);
        Route::get('ejercicios/{id}', [Paginas\EjerciciosController::class, 'show'])->whereNumber('id');
                 // L9 - Recursos
        Route::get('recursos', [Paginas\RecursosController::class, 'index']);
        Route::get('recursos/{id}', [Paginas\RecursosController::class, 'show'])->whereNumber('id');
    });
});

/*
|--------------------------------------------------------------------------
| ACCIONES: el puente de Spring envía aquí los formularios
|--------------------------------------------------------------------------
*/
Route::prefix('acciones')->group(function () {
    // L2 - Cuenta
    // Máximo 5 intentos por minuto para el mismo correo (ver AppServiceProvider)
    Route::post('login', [Acciones\CuentaController::class, 'login'])->middleware('throttle:login');
    Route::post('registro', [Acciones\CuentaController::class, 'registro']);
    Route::post('logout', [Acciones\CuentaController::class, 'logout']);

    // L3 - Recuperar contraseña
    Route::post('olvide-contrasena', [Acciones\CuentaController::class, 'olvide'])->middleware('throttle:correos');
    Route::post('restablecer', [Acciones\CuentaController::class, 'restablecer']);

    // Formularios que necesitan sesión: los agregan las siguientes tareas
    Route::middleware('auth:sanctum')->group(function () {
        //L4 - Recordatorios
        Route::post('recordatorios', [Acciones\RecordatoriosController::class, 'crear']);
        Route::post('recordatorios/{recordatorio}/alternar', [Acciones\RecordatoriosController::class, 'alternar']);
        Route::post('recordatorios/{recordatorio}/eliminar', [Acciones\RecordatoriosController::class, 'eliminar']);
        Route::post('recordatorios/{recordatorio}/probar', [Acciones\RecordatoriosController::class, 'probar']);

        Route::post('animo', [Acciones\AnimoController::class, 'guardar']);

                // L5 - Perfil
        Route::post('perfil', [Acciones\PerfilController::class, 'actualizar']);
                // L6 - Test emocional
        Route::post('test-emocional', [Acciones\TestController::class, 'guardar']);
                // L8 - Ejercicios
        Route::post('ejercicios/{id}/completar', [Acciones\EjerciciosController::class, 'completar'])->whereNumber('id');
        Route::post('ejercicios/{id}/favorito', [Acciones\EjerciciosController::class, 'favorito'])->whereNumber('id');
                // L9 - Recursos
        Route::post('recursos/{id}/favorito', [Acciones\RecursosController::class, 'favorito'])->whereNumber('id');

    });
});

/*
|--------------------------------------------------------------------------
| ARCHIVOS: respuestas que no son una página ni un formulario
|--------------------------------------------------------------------------
| El puente de Spring las descarga tal cual (por ejemplo, un PDF).
*/
Route::prefix('archivos')->middleware('auth:sanctum')->group(function () {
    // Reporte del historial del usuario, desde la página de perfil
    Route::get('reporte', [ReporteController::class, 'pdf']);
});

/*
|--------------------------------------------------------------------------
| ADMINISTRADOR: solo usuarios con es_admin = true
|--------------------------------------------------------------------------
| 'auth:sanctum' revisa que haya sesión (si no, 401) y 'admin' que sea
| administrador (si no, 403). {seccion} = usuarios, ejercicios, recursos,
| frases o lineas-ayuda (ver app/Support/AdminSecciones.php).
*/
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    $secciones = 'usuarios|ejercicios|recursos|frases|lineas-ayuda';

    Route::prefix('paginas/admin')->group(function () use ($secciones) {
        Route::get('/', [Paginas\AdminController::class, 'panel']);
        Route::get('{seccion}', [Paginas\AdminController::class, 'lista'])->where('seccion', $secciones);
        Route::get('{seccion}/nuevo', [Paginas\AdminController::class, 'nuevo'])->where('seccion', $secciones);
        Route::get('{seccion}/{id}/editar', [Paginas\AdminController::class, 'editar'])->where('seccion', $secciones)->whereNumber('id');
    });

    Route::prefix('acciones/admin')->group(function () use ($secciones) {
        Route::post('{seccion}', [Acciones\AdminController::class, 'crear'])->where('seccion', $secciones);
        Route::post('{seccion}/{id}', [Acciones\AdminController::class, 'actualizar'])->where('seccion', $secciones)->whereNumber('id');
        Route::post('{seccion}/{id}/eliminar', [Acciones\AdminController::class, 'eliminar'])->where('seccion', $secciones)->whereNumber('id');
    });
});
