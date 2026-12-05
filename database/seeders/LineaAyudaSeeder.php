<?php

namespace Database\Seeders;

use App\Models\LineaAyuda;
use Illuminate\Database\Seeder;

class LineaAyudaSeeder extends Seeder
{
    /**
     * Líneas de ayuda que muestra la página "Ayuda".
     * Para cambiarlas no hace falta tocar código: se editan en la tabla lineas_ayuda
     * (nombre, telefono, descripcion, url, orden y activo).
     * Este seeder se puede correr varias veces: actualiza por nombre y no duplica.
     */
    public function run(): void
    {
        $lineas = [
            [
                'nombre' => 'Línea 106',
                'telefono' => '106',
                'descripcion' => 'Escucha, apoyo emocional e intervención en crisis de salud mental. Es gratuita y confidencial, funciona las 24 horas todos los días y se marca desde cualquier celular o teléfono fijo.',
                'url' => 'https://minsalud.gov.co/salud/publica/salud-mental/Paginas/linea-106.aspx',
                'orden' => 1,
                'activo' => true,
            ],
            [
                'nombre' => 'Línea 123',
                'telefono' => '123',
                'descripcion' => 'Línea de urgencias y emergencias. Llama si tú o alguien cerca está en riesgo inmediato. Atiende las 24 horas del día.',
                'url' => null,
                'orden' => 2,
                'activo' => true,
            ],
        ];

        foreach ($lineas as $linea) {
            LineaAyuda::updateOrCreate(['nombre' => $linea['nombre']], $linea);
        }
    }
}
