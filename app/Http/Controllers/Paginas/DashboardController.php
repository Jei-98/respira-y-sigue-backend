<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\Ejercicio;
use App\Models\EjercicioRegistro;
use App\Models\EstadoAnimo;
use App\Models\Frase;
use App\Models\Recordatorio;
use App\Models\TestEmocional;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    use Responde;

    private const DIAS = ['lun', 'mar', 'mie', 'jue', 'vie', 'sab', 'dom'];

    // Solo se usan si la tabla "frases" está vacía (la frase normal sale de la base, igual que en el inicio)
    private const FRASES = [
        'No tienes que ser perfecto para avanzar, solo tienes que seguir.',
        'Respira. Estás exactamente donde necesitas estar.',
        'Cada pequeño paso cuenta, incluso los que no se ven.',
        'Está bien no estar bien todo el tiempo.',
        'Tu calma de hoy es el resultado de tu esfuerzo de ayer.',
        'Sé amable contigo mismo, estás haciendo lo mejor que puedes.',
        'La paz empieza con una respiración profunda.',
    ];

    // L5: página /dashboard
    public function show(Request $request)
    {
        $usuarioId = $request->user()->id;

        $animoHoy = EstadoAnimo::where('user_id', $usuarioId)
            ->whereDate('fecha', now())
            ->value('valor');
        $animoHoy = $animoHoy === null ? null : (int) $animoHoy;

        $ejerciciosSemana = EjercicioRegistro::where('user_id', $usuarioId)
            ->where('completado_en', '>=', now()->startOfWeek())
            ->count();
        $metaSemanal = 5;

        return $this->pagina('dashboard', [
            // Datos de la tabla 7.4 (D6)
            'animoHoy' => $animoHoy,
            'racha' => $this->racha($usuarioId),
            'proximoRecordatorio' => $this->proximoRecordatorio($usuarioId),
            'sugerencia' => $this->sugerencia($usuarioId, $animoHoy),
            'historial' => $this->historial($usuarioId),

            // Extras del panel anterior (el diseño puede usarlos si quiere)
            // La misma frase que muestra la página de inicio
            'frase' => Frase::where('dia_semana', now()->dayOfWeek)->value('texto')
                ?? self::FRASES[now()->dayOfWeek % count(self::FRASES)],
            'ejerciciosSemana' => $ejerciciosSemana,
            'metaSemanal' => $metaSemanal,
            'progreso' => (int) min(100, round($ejerciciosSemana / $metaSemanal * 100)),
        ]);
    }

    // Días seguidos con al menos un ejercicio. Si hoy aún no hizo ninguno, cuenta desde ayer.
    private function racha(int $usuarioId): int
    {
        $dias = EjercicioRegistro::where('user_id', $usuarioId)
            ->where('completado_en', '>=', now()->subDays(60)->startOfDay())
            ->pluck('completado_en')
            ->map(fn ($fecha) => Carbon::parse($fecha)->toDateString())
            ->unique()
            ->flip();

        $dia = now()->startOfDay();
        if (! isset($dias[$dia->toDateString()])) {
            $dia->subDay();
        }

        $racha = 0;
        while (isset($dias[$dia->toDateString()])) {
            $racha++;
            $dia->subDay();
        }

        return $racha;
    }

    // El siguiente recordatorio activo de hoy; si ya pasaron todos, el más temprano.
    private function proximoRecordatorio(int $usuarioId): ?array
    {
        $activos = Recordatorio::where('user_id', $usuarioId)
            ->where('activo', true)
            ->orderBy('hora');

        $recordatorio = (clone $activos)->where('hora', '>=', now()->format('H:i:s'))->first()
            ?? $activos->first();

        if (! $recordatorio) {
            return null;
        }

        return [
            'titulo' => $recordatorio->titulo,
            'hora' => substr($recordatorio->hora, 0, 5),
            'icono' => $recordatorio->icono,
        ];
    }

    // Ejercicio sugerido: según el test de hoy; si no hay test y el ánimo es bajo, uno de respiración.
    // Ejercicio recomendado. Es el MISMO durante todo el día (no cambia al recargar):
    // - si hizo el test hoy: uno de la categoría que recomendó el test;
    // - si no hay test pero marcó su ánimo: respiración si está mal (1-2), cualquiera si está bien;
    // - si no hizo ni el test ni marcó su ánimo: null, y el panel invita a hacer el test.
    private function sugerencia(int $usuarioId, ?int $animoHoy): ?array
    {
        $testHoy = TestEmocional::where('user_id', $usuarioId)
            ->whereDate('created_at', now())
            ->latest()
            ->first();

        if (! $testHoy && $animoHoy === null) {
            return null;
        }

        $consulta = Ejercicio::query()->orderBy('id');

        if ($testHoy) {
            $consulta->where('categoria', $testHoy->categoria_slug);
        } elseif ($animoHoy <= 2) {
            $consulta->where('categoria', 'respiracion');
        }

        $ids = $consulta->pluck('id');
        if ($ids->isEmpty()) {
            $ids = Ejercicio::orderBy('id')->pluck('id');
        }
        if ($ids->isEmpty()) {
            return null;
        }

        // Se elige con el día del año y la persona: cambia de un día a otro, no entre recargas.
        $ejercicio = Ejercicio::find($ids[($usuarioId + now()->dayOfYear) % $ids->count()]);

        return ['titulo' => $ejercicio->titulo, 'url' => '/ejercicios/'.$ejercicio->id];
    }


    // Los últimos 7 días (de más antiguo a hoy). Los días sin registro valen 0.
    private function historial(int $usuarioId)
    {
        $valores = EstadoAnimo::where('user_id', $usuarioId)
            ->whereDate('fecha', '>=', now()->subDays(6))
            ->get()
            ->mapWithKeys(fn ($e) => [$e->fecha->toDateString() => $e->valor]);

        return collect(range(6, 0))->map(function ($haceDias) use ($valores) {
            $dia = now()->subDays($haceDias);

            return [
                'dia' => self::DIAS[$dia->dayOfWeekIso - 1],
                'valor' => (int) ($valores[$dia->toDateString()] ?? 0),
            ];
        })->values();
    }
}