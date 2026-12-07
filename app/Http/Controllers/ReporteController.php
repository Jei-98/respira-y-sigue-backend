<?php

namespace App\Http\Controllers;

use App\Models\Ejercicio;
use App\Models\EjercicioRegistro;
use App\Models\EstadoAnimo;
use App\Models\Recordatorio;
use App\Models\TestEmocional;
use App\Services\RachaService;
use App\Support\Pdf;
use Illuminate\Http\Request;

/**
 * Reporte en PDF con el historial de la persona (se descarga desde Perfil).
 * Ruta: GET /api/archivos/reporte  (con sesión)
 */
class ReporteController extends Controller
{
    private const ANIMOS = [1 => 'Muy mal', 2 => 'Mal', 3 => 'Regular', 4 => 'Bien', 5 => 'Muy bien'];

    // Para que el archivo no crezca sin límite
    private const MAXIMO_FILAS = 100;

    public function pdf(Request $request, RachaService $rachas)
    {
        $usuario = $request->user();
        $id = $usuario->id;
        $ahora = now();

        $animos = EstadoAnimo::where('user_id', $id)
            ->orderByDesc('fecha')
            ->limit(self::MAXIMO_FILAS)
            ->get();

        $tests = TestEmocional::where('user_id', $id)
            ->latest()
            ->limit(self::MAXIMO_FILAS)
            ->get();

        $registros = EjercicioRegistro::where('user_id', $id)
            ->orderByDesc('completado_en')
            ->limit(self::MAXIMO_FILAS)
            ->get();
        $titulos = Ejercicio::whereIn('id', $registros->pluck('ejercicio_id')->unique())->pluck('titulo', 'id');

        $recordatorios = Recordatorio::where('user_id', $id)->orderBy('hora')->get();

        $promedio = EstadoAnimo::where('user_id', $id)
            ->where('fecha', '>=', $ahora->copy()->subDays(30)->toDateString())
            ->avg('valor');

        $pdf = new Pdf(
            'Reporte de bienestar - '.$usuario->name,
            'Este reporte es informativo y no es un diagnóstico. Si necesitas ayuda, llama a la Línea 106.'
        );

        $pdf->encabezado('Respira y Sigue · Reporte de bienestar', [
            $usuario->name.' — '.$usuario->email,
            'Generado el '.$ahora->format('d/m/Y').' a las '.$ahora->format('H:i'),
        ]);

        // 1. Resumen
        $pdf->titulo('Resumen');
        $racha = $rachas->de($id);
        $pdf->datosClave([
            'Ejercicios realizados' => EjercicioRegistro::where('user_id', $id)->count(),
            'Minutos de práctica' => (int) EjercicioRegistro::where('user_id', $id)->sum('minutos'),
            'Tests completados' => TestEmocional::where('user_id', $id)->count(),
            'Racha actual' => $racha.($racha === 1 ? ' día' : ' días'),
            'Ánimo promedio (30 días)' => $promedio === null ? 'Sin datos' : number_format((float) $promedio, 1, ',', '').' / 5',
            'Recordatorios activos' => $recordatorios->where('activo', true)->count(),
        ]);

        // 2. Estado de ánimo
        $pdf->titulo('Estado de ánimo');
        if ($animos->isEmpty()) {
            $pdf->parrafo('Aún no has registrado tu estado de ánimo.', 10.5, true);
        } else {
            $pdf->tabla(['Fecha', 'Ánimo', 'Nota'], $animos->map(fn ($a) => [
                $a->fecha->format('d/m/Y'),
                $a->valor.' - '.(self::ANIMOS[$a->valor] ?? ''),
                $a->nota ?? '',
            ])->all(), [80, 90, 342]);
        }

        // 3. Tests emocionales
        $pdf->titulo('Tests emocionales');
        if ($tests->isEmpty()) {
            $pdf->parrafo('Aún no has respondido el test emocional.', 10.5, true);
        } else {
            $pdf->tabla(['Fecha', 'Estrés', 'Ansiedad', 'Recomendación'], $tests->map(fn ($t) => [
                $t->created_at->format('d/m/Y'),
                $t->nivel_estres.' ('.$t->puntaje_estres.'/20)',
                $t->nivel_ansiedad.' ('.$t->puntaje_ansiedad.'/20)',
                $t->categoria_recomendada,
            ])->all(), [80, 120, 120, 192]);
        }

        // 4. Ejercicios realizados
        $pdf->titulo('Ejercicios realizados');
        if ($registros->isEmpty()) {
            $pdf->parrafo('Aún no has completado ejercicios.', 10.5, true);
        } else {
            $pdf->tabla(['Fecha', 'Ejercicio', 'Minutos', 'Ánimo después'], $registros->map(fn ($r) => [
                $r->completado_en ? $r->completado_en->format('d/m/Y H:i') : '',
                $titulos[$r->ejercicio_id] ?? 'Ejercicio',
                $r->minutos ?? '',
                $r->animo_despues ? $r->animo_despues.' - '.(self::ANIMOS[$r->animo_despues] ?? '') : '',
            ])->all(), [100, 232, 70, 110]);
        }

        // 5. Recordatorios
        $pdf->titulo('Recordatorios');
        if ($recordatorios->isEmpty()) {
            $pdf->parrafo('No tienes recordatorios.', 10.5, true);
        } else {
            $pdf->tabla(['Recordatorio', 'Hora', 'Días', 'Estado'], $recordatorios->map(fn ($r) => [
                $r->titulo,
                substr((string) $r->hora, 0, 5),
                empty($r->dias) ? 'Todos los días' : implode(', ', $r->dias),
                ($r->activo ? 'Activo' : 'Pausado').($r->notificar_correo ? ', con correo' : ''),
            ])->all(), [200, 60, 140, 112]);
        }

        $pdf->parrafo(
            'Si en algún momento sientes que no puedes con lo que estás viviendo, no estás solo o sola: '
            .'la Línea 106 y la Línea 123 atienden gratis las 24 horas.',
            10, true
        );

        $archivo = 'reporte-respira-y-sigue-'.$ahora->format('Y-m-d').'.pdf';

        return response($pdf->generar(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$archivo.'"',
            'Cache-Control' => 'no-store',
        ]);
    }
}
