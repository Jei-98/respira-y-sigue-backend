<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Ya no hay página de login en Laravel: quien no tenga sesión va al login de Spring.
        // (El puente siempre pide JSON, así que a él le llega un 401.)
        $middleware->redirectGuestsTo(fn () => config('app.frontend_url').'/login');

        // 'admin' = solo usuarios administradores (se usa en routes/api.php)
        $middleware->alias(['admin' => \App\Http\Middleware\EsAdmin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
