<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\LineaAyuda;

class AyudaController extends Controller
{
    use Responde;

    // Página de ayuda (templates/ayuda.html). Es pública: cualquiera debe poder verla sin iniciar sesión.
    public function index()
    {
        $lineas = LineaAyuda::where('activo', true)
            ->orderBy('orden')
            ->orderBy('id')
            ->get();

        return $this->pagina('ayuda', [
            'lineas' => $lineas->map(fn ($linea) => [
                'nombre' => $linea->nombre,
                'telefono' => $linea->telefono,
                'descripcion' => $linea->descripcion,
                'url' => $linea->url,
            ])->values(),
        ]);
    }
}
