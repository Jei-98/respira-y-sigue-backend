<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\EstadoAnimo;
use App\Services\RecomendacionService;
use Illuminate\Http\Request;

class AnimoController extends Controller
{
    use Responde;

    // Formulario "¿Cómo te sientes hoy?" (POST /animo)
    public function guardar(Request $request, RecomendacionService $recomendaciones)
    {
        $datos = $request->validate([
            'valor' => ['required', 'integer', 'between:1,5'],
            'nota' => ['nullable', 'string', 'max:500'],
            // Desde qué página se envió: el inicio (/) o el panel (/dashboard)
            'volver' => ['nullable', 'in:/,/dashboard'],
        ], [
            'valor.required' => 'Elige cómo te sientes hoy.',
            'valor.integer' => 'Elige una opción válida.',
            'valor.between' => 'Elige una opción válida.',
            'nota.max' => 'La nota puede tener máximo 500 caracteres.',
        ]);

        // Un registro por persona y por día: si ya existe, se actualiza
        EstadoAnimo::updateOrCreate(
            ['user_id' => $request->user()->id, 'fecha' => now()->toDateString()],
            ['valor' => $datos['valor'], 'nota' => $datos['nota'] ?? null],
        );

        return $this->accion($datos['volver'] ?? '/', [
            'resultado' => $recomendaciones->para((int) $datos['valor']),
        ]);
    }
}
