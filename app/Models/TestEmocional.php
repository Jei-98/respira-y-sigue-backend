<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestEmocional extends Model
{
    protected $table = 'tests_emocionales';

    protected $fillable = [
        'user_id',
        'puntaje_estres',
        'puntaje_ansiedad',
        'nivel_estres',
        'nivel_ansiedad',
        'categoria_recomendada',
        'categoria_slug',
        'respuestas',
    ];

    // Las 10 preguntas del test: 1 a 5 miden estrés, 6 a 10 miden ansiedad.
    public const PREGUNTAS = [
        1 => '¿Cómo ha sido tu nivel de estrés hoy?',
        2 => '¿Te ha costado concentrarte por el estrés?',
        3 => '¿Has sentido tensión física (dolor de cabeza, cuello o espalda)?',
        4 => '¿Sientes que tienes demasiadas responsabilidades encima?',
        5 => '¿Te cuesta relajarte al final del día?',
        6 => '¿Has sentido preocupación excesiva hoy?',
        7 => '¿Has tenido pensamientos acelerados o difíciles de controlar?',
        8 => '¿Has sentido palpitaciones o nerviosismo sin razón aparente?',
        9 => '¿Te ha costado conciliar el sueño por pensamientos ansiosos?',
        10 => '¿Sientes miedo o inquietud frente a situaciones cotidianas?',
    ];

    // Respuestas de cada pregunta, de la que más suma (4) a la que menos (0).
    // Cada pregunta tiene sus propias respuestas para que tengan sentido con lo que se pregunta.
    public const RESPUESTAS = [
        1 => [4 => 'Muy alto', 3 => 'Alto', 2 => 'Moderado', 1 => 'Bajo', 0 => 'Muy bajo o nada'],
        2 => [4 => 'Sí, no logré concentrarme', 3 => 'Sí, bastante', 2 => 'Un poco', 1 => 'Casi nada', 0 => 'No, me concentré bien'],
        3 => [4 => 'Sí, mucha y casi todo el día', 3 => 'Sí, bastante', 2 => 'Algo, de vez en cuando', 1 => 'Muy poca', 0 => 'No, nada'],
        4 => [4 => 'Sí, siento que no puedo con todo', 3 => 'Sí, bastantes', 2 => 'Algunas, pero las manejo', 1 => 'Pocas', 0 => 'No, para nada'],
        5 => [4 => 'Sí, no logro relajarme', 3 => 'Me cuesta bastante', 2 => 'A veces me cuesta', 1 => 'Casi siempre me relajo', 0 => 'No, me relajo con facilidad'],
        6 => [4 => 'Sí, casi todo el día', 3 => 'Sí, gran parte del día', 2 => 'En algunos momentos', 1 => 'Muy poco', 0 => 'No, nada'],
        7 => [4 => 'Sí, no pude controlarlos', 3 => 'Sí, varias veces', 2 => 'Alguna vez', 1 => 'Casi no', 0 => 'No'],
        8 => [4 => 'Sí, muchas veces', 3 => 'Sí, varias veces', 2 => 'Una o dos veces', 1 => 'Casi nada', 0 => 'No'],
        9 => [4 => 'Sí, casi no pude dormir', 3 => 'Sí, me costó bastante', 2 => 'Me costó un poco', 1 => 'Casi nada', 0 => 'No, dormí bien'],
        10 => [4 => 'Sí, casi todo el tiempo', 3 => 'Sí, con frecuencia', 2 => 'A veces', 1 => 'Rara vez', 0 => 'No, nunca'],
    ];

    protected function casts(): array
    {
        return [
            'respuestas' => 'array',
        ];
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}