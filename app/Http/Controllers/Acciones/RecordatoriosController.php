<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Mail\RecordatorioMail;
use App\Models\Recordatorio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RecordatoriosController extends Controller
{
    use Responde;

    // L4: crear un recordatorio
    public function crear(Request $request)
    {
        $datos = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'hora' => ['required', 'date_format:H:i'],
            'icono' => ['nullable', 'string', 'max:10'],
            'dias' => ['nullable', 'array'],
            'dias.*' => ['in:lun,mar,mie,jue,vie,sab,dom'],
        ], [
            'titulo.required' => 'Escribe un título para el recordatorio.',
            'hora.required' => 'Elige una hora.',
            'hora.date_format' => 'La hora debe tener el formato HH:MM.',
            'dias.*.in' => 'Elige días válidos.',
        ]);

        Recordatorio::create([
            'user_id' => $request->user()->id,
            'titulo' => $datos['titulo'],
            'hora' => $datos['hora'],
            'icono' => $datos['icono'] ?? '🔔',
            'dias' => $datos['dias'] ?? [],
            // La casilla sin marcar no se envía: boolean() la toma como false.
            'notificar_correo' => $request->boolean('notificar_correo'),
            'activo' => true,
        ]);

        return $this->accion('/recordatorios', ['mensaje' => 'Recordatorio creado.']);
    }

    // L4: pausar o activar
    public function alternar(Request $request, Recordatorio $recordatorio)
    {
        $this->verificarDueno($request, $recordatorio);

        $recordatorio->update(['activo' => ! $recordatorio->activo]);

        return $this->accion('/recordatorios', [
            'mensaje' => $recordatorio->activo ? 'Recordatorio activado.' : 'Recordatorio pausado.',
        ]);
    }

    // L4: eliminar
    public function eliminar(Request $request, Recordatorio $recordatorio)
    {
        $this->verificarDueno($request, $recordatorio);

        $recordatorio->delete();

        return $this->accion('/recordatorios', ['mensaje' => 'Recordatorio eliminado.']);
    }

    // L4: enviar un correo de prueba ahora mismo
    public function probar(Request $request, Recordatorio $recordatorio)
    {
        $this->verificarDueno($request, $recordatorio);

        Mail::to($request->user()->email)->send(new RecordatorioMail($recordatorio));

        return $this->accion('/recordatorios', [
            'mensaje' => 'Te enviamos un correo de prueba. Revisa tu bandeja de entrada.',
        ]);
    }

    // Nadie puede tocar recordatorios de otra persona.
    private function verificarDueno(Request $request, Recordatorio $recordatorio): void
    {
        abort_unless($recordatorio->user_id === $request->user()->id, 403);
    }
}