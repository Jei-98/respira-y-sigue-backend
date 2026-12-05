<?php

namespace Database\Seeders;

use App\Models\Frase;
use Illuminate\Database\Seeder;

class FraseSeeder extends Seeder
{
    public function run(): void
    {
        // dia_semana sigue a Carbon: 0 = domingo, 1 = lunes ... 6 = sábado
        $frases = [
            0 => 'La paz empieza con una respiración profunda.',
            1 => 'No tienes que ser perfecto para avanzar, solo tienes que seguir.',
            2 => 'Respira. Estás exactamente donde necesitas estar.',
            3 => 'Cada pequeño paso cuenta, incluso los que no se ven.',
            4 => 'Está bien no estar bien todo el tiempo.',
            5 => 'Tu calma de hoy es el resultado de tu esfuerzo de ayer.',
            6 => 'Sé amable contigo mismo, estás haciendo lo mejor que puedes.',
        ];

        // updateOrCreate: se puede correr varias veces sin duplicar frases
        foreach ($frases as $dia => $texto) {
            Frase::updateOrCreate(['dia_semana' => $dia], ['texto' => $texto]);
        }
    }
}
