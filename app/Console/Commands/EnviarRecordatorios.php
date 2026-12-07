<?php

namespace App\Console\Commands;

use App\Mail\RecordatorioMail;
use App\Models\Recordatorio;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnviarRecordatorios extends Command
{
    protected $signature = 'recordatorios:enviar';

    protected $description = 'Envía por correo los recordatorios programados para este minuto';

    public function handle(): int
    {
        $ahora = now(); // hora de Bogotá (config/app.php)
        $hoy = ['lun', 'mar', 'mie', 'jue', 'vie', 'sab', 'dom'][$ahora->dayOfWeekIso - 1];

        // Recordatorios activos, con aviso por correo, programados para este minuto
        // o hasta 5 minutos antes (por si el reloj se retrasó o el contenedor estaba arrancando).
        // Como se guarda ultimo_envio, ninguno se envía dos veces el mismo día.
        $desde = $ahora->copy()->subMinutes(5);
        $recordatorios = Recordatorio::with('user')
            ->where('activo', true)
            ->where('notificar_correo', true)
            ->whereTime('hora', '>=', $desde->isSameDay($ahora) ? $desde->format('H:i:00') : '00:00:00')
            ->whereTime('hora', '<=', $ahora->format('H:i:59'))
            ->get();

        $enviados = 0;

        foreach ($recordatorios as $recordatorio) {
            // Si tiene días elegidos y hoy no es uno de ellos, se salta.
            if (! empty($recordatorio->dias) && ! in_array($hoy, $recordatorio->dias)) {
                continue;
            }

            // Si ya se envió hoy, no se repite.
            if ($recordatorio->ultimo_envio && $recordatorio->ultimo_envio->isSameDay($ahora)) {
                continue;
            }

            try {
                Mail::to($recordatorio->user->email)->send(new RecordatorioMail($recordatorio));
                $recordatorio->update(['ultimo_envio' => $ahora]);
                $enviados++;
            } catch (\Throwable $e) {
                // Si un correo falla, se anota y se sigue con los demás
                Log::error("No se pudo enviar el recordatorio {$recordatorio->id}: ".$e->getMessage());
            }
        }

        $this->info("Recordatorios enviados: {$enviados}");

        return self::SUCCESS;
    }
}