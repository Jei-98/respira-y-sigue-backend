<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Portero de las rutas de administración: solo deja pasar a usuarios con es_admin = true.
 * Si no hay sesión, antes ya respondió 401 el middleware auth:sanctum.
 */
class EsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->es_admin, 403, 'Esta sección es solo para administradores.');

        return $next($request);
    }
}
