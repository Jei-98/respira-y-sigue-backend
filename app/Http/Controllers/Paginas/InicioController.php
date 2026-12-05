<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\EstadoAnimo;
use App\Models\Frase;

class InicioController extends Controller
{
    use Responde;

    // Página de inicio (templates/index.html). Es pública: sin sesión, animoHoy es null.
    public function inicio()
    {
        $usuario = auth('sanctum')->user();

        $animoHoy = $usuario
            ? EstadoAnimo::where('user_id', $usuario->id)
                ->whereDate('fecha', now()->toDateString())
                ->value('valor')
            : null;

        return $this->pagina('index', [
            'frase' => Frase::where('dia_semana', now()->dayOfWeek)->value('texto'),
            'animoHoy' => $animoHoy === null ? null : (int) $animoHoy,
            // El resultado llega como flash después de guardar el ánimo (ver AnimoController)
            'resultado' => null,
        ]);
    }
}
