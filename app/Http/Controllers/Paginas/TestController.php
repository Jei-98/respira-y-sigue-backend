<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\TestEmocional;
use Illuminate\Http\Request;

class TestController extends Controller
{
    use Responde;

    private const ORDEN_NIVELES = ['Bajo', 'Moderado', 'Alto', 'Muy alto'];

    // L6: página /test-emocional (las preguntas)
    public function show(Request $request)
    {
        $opciones = collect(TestEmocional::OPCIONES)
            ->map(fn ($texto, $valor) => ['valor' => $valor, 'texto' => $texto])
            ->values();

        $preguntas = collect(TestEmocional::PREGUNTAS)
            ->map(fn ($texto, $id) => [
                'id' => $id,
                'texto' => $texto,
                'opciones' => $opciones,
            ])
            ->values();

        // Extra: si ya hizo el test hoy, el diseño puede mostrar un enlace a su resultado.
        $testHoy = TestEmocional::where('user_id', $request->user()->id)
            ->whereDate('created_at', now())
            ->latest()
            ->value('id');

        return $this->pagina('test-emocional', [
            'preguntas' => $preguntas,
            'testHoy' => $testHoy,
        ]);
    }

    // L6: página /test-emocional/resultado/{id}
    public function resultado(Request $request, TestEmocional $test)
    {
        // Solo el dueño puede ver su resultado.
        abort_unless($test->user_id === $request->user()->id, 403);

        // El nivel general es el más alto de los dos.
        $nivelGeneral = self::ORDEN_NIVELES[max(
            array_search($test->nivel_estres, self::ORDEN_NIVELES),
            array_search($test->nivel_ansiedad, self::ORDEN_NIVELES),
        )];

        return $this->pagina('test-emocional-resultado', [
            'test' => [
                'id' => $test->id,
                'fecha' => $test->created_at->format('d/m/Y'),

                // Datos de la tabla 7.4 (D8)
                'puntaje' => $test->puntaje_estres + $test->puntaje_ansiedad, // sobre 40
                'nivel' => $nivelGeneral,
                'mensaje' => 'Te recomendamos: '.$test->categoria_recomendada,

                // Extras: el detalle como en la versión anterior
                'nivelEstres' => $test->nivel_estres,
                'puntajeEstres' => $test->puntaje_estres,
                'nivelAnsiedad' => $test->nivel_ansiedad,
                'puntajeAnsiedad' => $test->puntaje_ansiedad,
                'puntajeMaximo' => 20,
                'recomendacion' => $test->categoria_recomendada,
                'categoria' => $test->categoria_slug,
                'urlEjercicios' => '/ejercicios?categoria='.$test->categoria_slug,
            ],
        ]);
    }
}