<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\Favorito;
use App\Models\Recurso;
use Illuminate\Http\Request;

class RecursosController extends Controller
{
    use Responde;

    // POST /recursos/{id}/favorito: si ya era favorito lo quita; si no, lo marca.
    // Usa la misma tabla `favoritos` de los ejercicios, con tipo = 'recurso'.
    public function favorito(Request $request, $id)
    {
        $recurso = Recurso::findOrFail($id);

        $favorito = [
            'user_id' => $request->user()->id,
            'tipo' => 'recurso',
            'elemento_id' => $recurso->id,
        ];

        if (Favorito::where($favorito)->delete() > 0) {
            $mensaje = 'Quitaste el recurso de tus favoritos.';
        } else {
            Favorito::create($favorito);
            $mensaje = 'Agregaste el recurso a tus favoritos.';
        }

        // Vuelve a la misma lista (con su filtro, búsqueda y página), si el formulario lo indicó.
        $volver = $request->input('volver');
        $destino = is_string($volver) && preg_match('~^/recursos(\?[^\s#]*)?$~D', $volver) ? $volver : '/recursos';

        return $this->accion($destino, ['mensaje' => $mensaje]);
    }
}
