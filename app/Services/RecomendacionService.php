<?php

namespace App\Services;

use App\Models\Ejercicio;
use App\Models\Recurso;

/**
 * Decide qué sugerirle a la persona según su ánimo de hoy.
 *
 * 1 = Muy mal, 2 = Mal  -> un ejercicio de respiración
 * 3 = Regular           -> un ejercicio de mindfulness
 * 4 = Bien, 5 = Muy bien -> una lectura
 *
 * Las urls son rutas del FRONTEND (las que sirve Spring), no del API.
 */
class RecomendacionService
{
    /**
     * @return array{mensaje: string, sugerencia: array{titulo: string, url: string}|null}
     */
    public function para(int $valor): array
    {
        if ($valor <= 2) {
            $ejercicio = Ejercicio::where('categoria', 'respiracion')->inRandomOrder()->first();

            return [
                'mensaje' => 'Gracias por contarnos cómo te sientes. Hoy puede ayudarte un ejercicio de respiración.',
                'sugerencia' => $this->ejercicio($ejercicio),
            ];
        }

        if ($valor >= 4) {
            $lectura = Recurso::where('tipo', 'lectura')->inRandomOrder()->first();

            return [
                'mensaje' => '¡Qué bueno que te sientas bien! Aprovecha el momento con esta lectura.',
                'sugerencia' => $lectura
                    ? ['titulo' => $lectura->titulo, 'url' => '/recursos/'.$lectura->id]
                    : null,
            ];
        }

        $ejercicio = Ejercicio::where('categoria', 'mindfulness')->inRandomOrder()->first();

        return [
            'mensaje' => 'Un día regular también cuenta. Este ejercicio de mindfulness puede ayudarte a estar presente.',
            'sugerencia' => $this->ejercicio($ejercicio),
        ];
    }

    private function ejercicio(?Ejercicio $ejercicio): ?array
    {
        return $ejercicio
            ? ['titulo' => $ejercicio->titulo, 'url' => '/ejercicios/'.$ejercicio->id]
            : null;
    }
}
