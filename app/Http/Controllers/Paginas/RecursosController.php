<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\EstadoAnimo;
use App\Models\Favorito;
use App\Models\Recurso;
use Illuminate\Http\Request;

class RecursosController extends Controller
{
    use Responde;

    // Lista (templates/recursos.html): ?tipo=...&buscar=...&page=...  (9 por página)
    public function index(Request $request)
    {
        $usuario = $request->user();

        $tipo = $request->query('tipo');
        $buscar = $request->query('buscar');
        $tipo = is_string($tipo) ? trim($tipo) : '';
        $buscar = is_string($buscar) ? trim($buscar) : '';

        $paginador = Recurso::query()
            ->when($tipo !== '', fn ($consulta) => $consulta->where('tipo', $tipo))
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $consulta->where(function ($grupo) use ($buscar) {
                    $grupo->where('titulo', 'like', '%'.$buscar.'%')
                        ->orWhere('descripcion', 'like', '%'.$buscar.'%')
                        ->orWhere('etiquetas', 'like', '%'.$buscar.'%');
                });
            })
            ->orderBy('id')
            ->paginate(9);

        $favoritos = Favorito::where('user_id', $usuario->id)
            ->where('tipo', 'recurso')
            ->pluck('elemento_id')
            ->all();

        // Recomendados: los que ayudan con el ánimo de hoy. Sin ánimo registrado hoy, la lista va vacía.
        $animoHoy = EstadoAnimo::where('user_id', $usuario->id)
            ->whereDate('fecha', now()->toDateString())
            ->value('valor');

        $recomendados = $animoHoy === null
            ? collect()
            : Recurso::where('animo_sugerido', $animoHoy)->orderBy('id')->limit(3)->get();

        return $this->pagina('recursos', [
            'recursos' => $paginador->getCollection()
                ->map(fn ($recurso) => $this->resumen($recurso, $favoritos))
                ->values(),
            'recomendados' => $recomendados
                ->map(fn ($recurso) => $this->resumen($recurso, $favoritos))
                ->values(),
            'pagina' => $paginador->currentPage(),
            'totalPaginas' => $paginador->lastPage(),
            'tipo' => $tipo,
            'buscar' => $buscar,
        ]);
    }

    // Detalle (templates/recurso-detalle.html). Un id que no existe responde 404.
    public function show($id)
    {
        $recurso = Recurso::findOrFail($id);

        return $this->pagina('recurso-detalle', [
            'recurso' => [
                'id' => $recurso->id,
                'titulo' => $recurso->titulo,
                'tipo' => $recurso->tipo,
                'contenido' => $recurso->contenido,
                'url' => $recurso->url,
                'embedUrl' => $recurso->embedUrl(), // solo si es un video de YouTube
            ],
        ]);
    }

    private function resumen(Recurso $recurso, array $favoritos): array
    {
        return [
            'id' => $recurso->id,
            'titulo' => $recurso->titulo,
            'tipo' => $recurso->tipo,
            'icono' => $recurso->icono,
            'descripcion' => $recurso->descripcion,
            'minutosLectura' => $recurso->minutos_lectura,
            'favorito' => in_array($recurso->id, $favoritos),
        ];
    }
}
