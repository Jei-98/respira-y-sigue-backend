<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\Ejercicio;
use App\Models\EjercicioRegistro;
use App\Models\Favorito;
use Illuminate\Http\Request;

class EjerciciosController extends Controller
{
    use Responde;

    // POST /ejercicios/{id}/completar  (campos opcionales: animo_despues, minutos)
    public function completar(Request $request, $id)
    {
        $ejercicio = Ejercicio::findOrFail($id);

        $datos = $request->validate([
            'animo_despues' => ['nullable', 'integer', 'between:1,5'],
            'minutos' => ['nullable', 'integer', 'between:1,600'],
        ], [
            'animo_despues.integer' => 'Elige una opción válida para cómo te sientes.',
            'animo_despues.between' => 'Elige una opción válida para cómo te sientes.',
            'minutos.integer' => 'Escribe los minutos con un número.',
            'minutos.between' => 'Los minutos deben estar entre 1 y 600.',
        ]);

        EjercicioRegistro::create([
            'user_id' => $request->user()->id,
            'ejercicio_id' => $ejercicio->id,
            // Si no se envían los minutos, se usa la duración del ejercicio
            'minutos' => $datos['minutos'] ?? $ejercicio->duracion_minutos,
            'animo_despues' => $datos['animo_despues'] ?? null,
            'completado_en' => now(), // hora de Colombia (config/app.php)
        ]);

        return $this->accion('/ejercicios', ['mensaje' => '¡Ejercicio completado!']);
    }

    // POST /ejercicios/{id}/favorito: si ya era favorito lo quita; si no, lo marca
    public function favorito(Request $request, $id)
    {
        $ejercicio = Ejercicio::findOrFail($id);

        $favorito = [
            'user_id' => $request->user()->id,
            'tipo' => 'ejercicio',
            'elemento_id' => $ejercicio->id,
        ];

        if (Favorito::where($favorito)->delete() > 0) {
            $mensaje = 'Quitaste el ejercicio de tus favoritos.';
        } else {
            Favorito::create($favorito);
            $mensaje = 'Agregaste el ejercicio a tus favoritos.';
        }

        // Vuelve a la misma lista (con su filtro, búsqueda y página), si el formulario lo indicó.
        $volver = $request->input('volver');
        $destino = is_string($volver) && preg_match('~^/ejercicios(\?[^\s#]*)?$~D', $volver) ? $volver : '/ejercicios';

        return $this->accion($destino, ['mensaje' => $mensaje]);
    }
}
