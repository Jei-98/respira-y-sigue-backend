<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\Recordatorio;
use Illuminate\Http\Request;

class RecordatoriosController extends Controller
{
    use Responde;

    // L4: página /recordatorios
    public function index(Request $request)
    {
        $recordatorios = Recordatorio::where('user_id', $request->user()->id)
            ->orderBy('hora')
            ->get()
            // Claves IGUALES a la tabla 7.4 de la guía (D4).
            ->map(fn ($r) => [
                'id' => $r->id,
                'icono' => $r->icono,
                'titulo' => $r->titulo,
                'hora' => substr($r->hora, 0, 5), // "07:30"
                'dias' => $r->dias ?? [],
                'notificarCorreo' => $r->notificar_correo,
                'activo' => $r->activo,
            ]);

        return $this->pagina('recordatorios', [
            'recordatorios' => $recordatorios,
        ]);
    }
}