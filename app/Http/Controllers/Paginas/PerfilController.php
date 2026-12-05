<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\EjercicioRegistro;
use App\Models\Recordatorio;
use App\Models\TestEmocional;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PerfilController extends Controller
{
    use Responde;

    // L5: página /perfil
    public function show(Request $request)
    {
        $usuario = $request->user();

        // "usuario" (name, email) ya lo envía pagina() automáticamente.
        return $this->pagina('perfil', [
            'perfil' => [
                'name' => $usuario->name,
                'email' => $usuario->email,
                'fechaNacimiento' => $usuario->fecha_nacimiento
                    ? Carbon::parse($usuario->fecha_nacimiento)->toDateString()
                    : null,
                'genero' => $usuario->genero,
            ],
            'actividad' => [
                'ejerciciosRealizados' => EjercicioRegistro::where('user_id', $usuario->id)->count(),
                'testsCompletados' => TestEmocional::where('user_id', $usuario->id)->count(),
                'recordatoriosActivos' => Recordatorio::where('user_id', $usuario->id)->where('activo', true)->count(),
            ],
        ]);
    }
}