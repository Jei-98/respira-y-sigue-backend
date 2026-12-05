<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\TestEmocional;
use Illuminate\Http\Request;

class TestController extends Controller
{
    use Responde;

    // L6: formulario del test
    public function guardar(Request $request)
    {
        // Las 10 respuestas son obligatorias y valen de 0 a 4.
        $reglas = [];
        $mensajes = [];
        foreach (array_keys(TestEmocional::PREGUNTAS) as $i) {
            $reglas["p{$i}"] = ['required', 'integer', 'between:0,4'];
            $mensajes["p{$i}.required"] = "Responde la pregunta {$i}.";
            $mensajes["p{$i}.integer"] = "La respuesta de la pregunta {$i} no es válida.";
            $mensajes["p{$i}.between"] = "La respuesta de la pregunta {$i} no es válida.";
        }

        $respuestas = $request->validate($reglas, $mensajes);

        // Preguntas 1 a 5 = estrés; 6 a 10 = ansiedad (cada uno de 0 a 20).
        $puntajeEstres = $respuestas['p1'] + $respuestas['p2'] + $respuestas['p3'] + $respuestas['p4'] + $respuestas['p5'];
        $puntajeAnsiedad = $respuestas['p6'] + $respuestas['p7'] + $respuestas['p8'] + $respuestas['p9'] + $respuestas['p10'];

        $nivelEstres = $this->calcularNivel($puntajeEstres);
        $nivelAnsiedad = $this->calcularNivel($puntajeAnsiedad);

        $recomendacion = $this->recomendarCategoria($puntajeEstres, $puntajeAnsiedad, $nivelEstres, $nivelAnsiedad);

        $test = TestEmocional::create([
            'user_id' => $request->user()->id,
            'puntaje_estres' => $puntajeEstres,
            'puntaje_ansiedad' => $puntajeAnsiedad,
            'nivel_estres' => $nivelEstres,
            'nivel_ansiedad' => $nivelAnsiedad,
            'categoria_recomendada' => $recomendacion['texto'],
            'categoria_slug' => $recomendacion['slug'],
            'respuestas' => $respuestas,
        ]);

        return $this->accion('/test-emocional/resultado/'.$test->id, [
            'mensaje' => '¡Gracias por responder! Este es tu resultado de hoy.',
        ]);
    }

    // Igual que en la versión anterior
    private function calcularNivel(int $puntaje): string
    {
        return match (true) {
            $puntaje <= 5 => 'Bajo',
            $puntaje <= 10 => 'Moderado',
            $puntaje <= 15 => 'Alto',
            default => 'Muy alto',
        };
    }

    // Igual que en la versión anterior
    private function recomendarCategoria(int $puntajeEstres, int $puntajeAnsiedad, string $nivelEstres, string $nivelAnsiedad): array
    {
        if ($nivelEstres === 'Bajo' && $nivelAnsiedad === 'Bajo') {
            return ['texto' => 'Meditaciones (mantenimiento)', 'slug' => 'meditacion'];
        }

        if ($puntajeEstres > $puntajeAnsiedad) {
            return in_array($nivelEstres, ['Alto', 'Muy alto'])
                ? ['texto' => 'Respiración guiada', 'slug' => 'respiracion']
                : ['texto' => 'Relajación muscular', 'slug' => 'relajacion'];
        }

        if ($puntajeAnsiedad > $puntajeEstres) {
            return in_array($nivelAnsiedad, ['Alto', 'Muy alto'])
                ? ['texto' => 'Mindfulness', 'slug' => 'mindfulness']
                : ['texto' => 'Meditaciones', 'slug' => 'meditacion'];
        }

        return ['texto' => 'Respiración guiada y Mindfulness', 'slug' => 'respiracion'];
    }
}