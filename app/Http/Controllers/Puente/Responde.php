<?php

namespace App\Http\Controllers\Puente;

use Illuminate\Http\JsonResponse;

/**
 * Respuestas para el PUENTE de Spring Boot.
 *
 * - pagina(): Spring pinta templates/{vista}.html con los datos.
 * - accion(): Spring redirige a la ruta y muestra los mensajes flash.
 *
 * Las claves de $datos y $flash deben llamarse EXACTAMENTE como en la
 * tabla de la sección 7.4 de la guía (por ejemplo duracionMinutos, animoHoy).
 */
trait Responde
{
    protected function pagina(string $vista, array $datos = []): JsonResponse
    {
        $usuario = auth('sanctum')->user();

        return response()->json([
            'vista' => $vista,
            'datos' => $datos + [
                'usuario' => $usuario
                    ? [
                        'id' => $usuario->id,
                        'name' => $usuario->name,
                        'email' => $usuario->email,
                        // Para mostrar el enlace "Administración" en el menú
                        'esAdmin' => (bool) $usuario->es_admin,
                    ]
                    : null,
            ],
        ]);
    }

    /**
     * @param  string  $ruta   A dónde ir después, por ejemplo '/ejercicios'.
     * @param  array   $flash  Mensajes para la siguiente página: ['mensaje' => '...'] o ['error' => '...'].
     * @param  array   $extra  Opcional: ['token' => '...'] al entrar o ['cerrarSesion' => true] al salir.
     */
    protected function accion(string $ruta, array $flash = [], array $extra = []): JsonResponse
    {
        return response()->json(['redirigir' => $ruta, 'flash' => (object) $flash] + $extra);
    }
}