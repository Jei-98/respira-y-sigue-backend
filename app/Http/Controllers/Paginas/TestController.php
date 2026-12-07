<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\Ejercicio;
use App\Models\TestEmocional;
use Illuminate\Http\Request;

class TestController extends Controller
{
    use Responde;

    private const ORDEN_NIVELES = ['Bajo', 'Moderado', 'Alto', 'Muy alto'];

    // L6: página /test-emocional (las preguntas)
    public function show(Request $request)
    {
        // Cada pregunta con sus propias respuestas (de la que más suma a la que menos)
        $preguntas = collect(TestEmocional::PREGUNTAS)
            ->map(fn ($texto, $id) => [
                'id' => $id,
                'texto' => $texto,
                'opciones' => collect(TestEmocional::RESPUESTAS[$id])
                    ->map(fn ($respuesta, $valor) => ['valor' => $valor, 'texto' => $respuesta])
                    ->values(),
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

        // Ejercicios concretos de la categoría recomendada: el primero es "el" recomendado
        $ejercicios = Ejercicio::where('categoria', $test->categoria_slug)
            ->orderBy('id')
            ->limit(4)
            ->get()
            ->map(fn ($e) => [
                'id' => $e->id,
                'titulo' => $e->titulo,
                'descripcion' => $e->descripcion,
                'duracionMinutos' => $e->duracion_minutos,
                'url' => '/ejercicios/'.$e->id,
            ]);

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

                // Por qué se recomienda eso, en palabras sencillas
                'explicacion' => $this->explicacion($test),
            ],

            // El ejercicio principal (o null si no hay ejercicios de esa categoría)
            'ejercicioRecomendado' => $ejercicios->first(),
            // Otros ejercicios de la misma categoría
            'otrosEjercicios' => $ejercicios->slice(1)->values(),
        ]);
    }

    private function explicacion(TestEmocional $test): string
    {
        if ($test->nivel_estres === 'Bajo' && $test->nivel_ansiedad === 'Bajo') {
            return 'Tu estrés y tu ansiedad salieron bajos. ¡Bien! Te recomendamos '
                .$test->categoria_recomendada.' para mantener ese equilibrio.';
        }

        if ($test->puntaje_estres > $test->puntaje_ansiedad) {
            return 'Hoy pesa más el estrés (nivel '.mb_strtolower($test->nivel_estres).', '.$test->puntaje_estres
                .' de 20) que la ansiedad. Por eso te recomendamos '.$test->categoria_recomendada.'.';
        }

        if ($test->puntaje_ansiedad > $test->puntaje_estres) {
            return 'Hoy pesa más la ansiedad (nivel '.mb_strtolower($test->nivel_ansiedad).', '.$test->puntaje_ansiedad
                .' de 20) que el estrés. Por eso te recomendamos '.$test->categoria_recomendada.'.';
        }

        return 'Tu estrés y tu ansiedad salieron parecidos ('.$test->puntaje_estres
            .' de 20). Por eso te recomendamos '.$test->categoria_recomendada.'.';
    }
}
