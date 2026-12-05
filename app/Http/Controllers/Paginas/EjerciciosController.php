<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\Ejercicio;
use App\Models\Favorito;
use App\Services\RachaService;
use Illuminate\Http\Request;

class EjerciciosController extends Controller
{
    use Responde;

    // Lista con filtros (templates/ejercicios.html): ?categoria=...&buscar=...
    public function index(Request $request, RachaService $racha)
    {
        $usuario = $request->user();

        $categoria = $request->query('categoria');
        $buscar = $request->query('buscar');
        $categoria = is_string($categoria) ? trim($categoria) : '';
        $buscar = is_string($buscar) ? trim($buscar) : '';

        $ejercicios = Ejercicio::query()
            ->when($categoria !== '', fn ($consulta) => $consulta->where('categoria', $categoria))
            ->when($buscar !== '', fn ($consulta) => $consulta->where('titulo', 'like', '%'.$buscar.'%'))
            ->orderBy('categoria')
            ->orderBy('titulo')
            ->get();

        $favoritos = Favorito::where('user_id', $usuario->id)
            ->where('tipo', 'ejercicio')
            ->pluck('elemento_id')
            ->all();

        return $this->pagina('ejercicios', [
            'ejercicios' => $ejercicios->map(fn ($ejercicio) => [
                'id' => $ejercicio->id,
                'titulo' => $ejercicio->titulo,
                'categoria' => $ejercicio->categoria,
                'descripcion' => $ejercicio->descripcion,
                'duracionMinutos' => $ejercicio->duracion_minutos,
                'favorito' => in_array($ejercicio->id, $favoritos),
            ])->values(),
            'racha' => $racha->de($usuario->id),
            'categoria' => $categoria,
            'buscar' => $buscar,
        ]);
    }

    // Detalle (templates/ejercicio-detalle.html). Un id que no existe responde 404.
    public function show($id)
    {
        $ejercicio = Ejercicio::findOrFail($id);

        return $this->pagina('ejercicio-detalle', [
            'ejercicio' => [
                'id' => $ejercicio->id, // lo necesita el formulario de completar
                'titulo' => $ejercicio->titulo,
                'descripcion' => $ejercicio->descripcion,
                'instrucciones' => $ejercicio->instrucciones,
                'duracionMinutos' => $ejercicio->duracion_minutos,
                'categoria' => $ejercicio->categoria,
            ],
        ]);
    }
}
