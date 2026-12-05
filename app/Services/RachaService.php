<?php

namespace App\Services;

use App\Models\EjercicioRegistro;

/**
 * Racha = cuántos días seguidos la persona completó al menos un ejercicio.
 *
 * Si hoy todavía no ha hecho ninguno, la racha sigue viva contando desde ayer.
 * Los días se cuentan con la hora de Colombia (timezone de config/app.php).
 * Solo mira los últimos 60 días, igual que la racha del dashboard (L5), para que ambas den el mismo número.
 * La usa la página de ejercicios (L8) y también la puede usar el dashboard (L5).
 */
class RachaService
{
    public function de(int $userId): int
    {
        $dias = EjercicioRegistro::where('user_id', $userId)
            ->where('completado_en', '>=', now()->subDays(60)->startOfDay()) // misma ventana que el dashboard (L5)
            ->get(['completado_en'])
            ->map(fn ($registro) => $registro->completado_en->toDateString())
            ->unique()
            ->flip(); // las fechas quedan como claves para consultarlas rápido

        $dia = now()->startOfDay();

        if (! $dias->has($dia->toDateString())) {
            $dia = $dia->subDay();
        }

        $racha = 0;

        while ($dias->has($dia->toDateString())) {
            $racha++;
            $dia = $dia->subDay();
        }

        return $racha;
    }
}
