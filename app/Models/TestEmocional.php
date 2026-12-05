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

    // Las 5 opciones de respuesta, con su puntaje.
    public const OPCIONES = [
        4 => 'Casi siempre',
        3 => 'Frecuentemente',
        2 => 'A veces',
        1 => 'Rara vez',
        0 => 'Nunca',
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