<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\EjercicioRegistro;
use App\Models\EstadoAnimo;
use App\Models\Recordatorio;
use App\Models\TestEmocional;
use App\Models\User;
use App\Support\AdminSecciones;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * ADMINISTRADOR - páginas (GET). Solo entran usuarios con es_admin (middleware 'admin').
 *
 *   /api/paginas/admin                       → panel con números generales
 *   /api/paginas/admin/{seccion}             → lista con buscador y páginas
 *   /api/paginas/admin/{seccion}/nuevo       → formulario vacío
 *   /api/paginas/admin/{seccion}/{id}/editar → formulario con los datos
 *
 * Las mismas 3 plantillas de Spring sirven para todas las secciones,
 * porque aquí se envía qué columnas y qué campos mostrar.
 */
class AdminController extends Controller
{
    use Responde;

    private const POR_PAGINA = 15;

    public function panel()
    {
        $tarjetas = collect(AdminSecciones::todas())->map(fn ($s, $slug) => [
            'slug' => $slug,
            'titulo' => $s['titulo'],
            'icono' => $s['icono'],
            'total' => $s['modelo']::count(),
        ])->values();

        return $this->pagina('admin/panel', [
            'secciones' => AdminSecciones::menu(),
            'tarjetas' => $tarjetas,
            'estadisticas' => [
                ['nombre' => 'Administradores', 'valor' => User::where('es_admin', true)->count()],
                ['nombre' => 'Estados de ánimo registrados', 'valor' => EstadoAnimo::count()],
                ['nombre' => 'Tests emocionales respondidos', 'valor' => TestEmocional::count()],
                ['nombre' => 'Ejercicios completados', 'valor' => EjercicioRegistro::count()],
                ['nombre' => 'Recordatorios activos', 'valor' => Recordatorio::where('activo', true)->count()],
            ],
        ]);
    }

    public function lista(Request $request, string $seccion)
    {
        $s = AdminSecciones::obtener($seccion);
        $buscar = trim((string) $request->query('buscar', ''));

        $consulta = $s['modelo']::query()->orderBy($seccion === 'lineas-ayuda' ? 'orden' : ($seccion === 'frases' ? 'dia_semana' : 'id'));
        if ($buscar !== '') {
            $consulta->where(function ($q) use ($s, $buscar) {
                foreach ($s['buscarEn'] as $campo) {
                    $q->orWhere($campo, 'like', "%{$buscar}%");
                }
            });
        }
        $pagina = $consulta->paginate(self::POR_PAGINA)->withQueryString();

        return $this->pagina('admin/lista', [
            'secciones' => AdminSecciones::menu(),
            'seccion' => $this->resumen($s),
            'columnas' => collect($s['columnas'])->map(fn ($etiqueta, $campo) => ['campo' => $campo, 'etiqueta' => $etiqueta])->values(),
            'filas' => collect($pagina->items())->map(fn (Model $r) => [
                'id' => $r->getKey(),
                'valores' => collect(array_keys($s['columnas']))->map(fn ($campo) => AdminSecciones::mostrar($campo, $r->{$campo}))->values(),
            ])->values(),
            'buscar' => $buscar,
            'pagina' => $pagina->currentPage(),
            'totalPaginas' => $pagina->lastPage(),
            'total' => $pagina->total(),
        ]);
    }

    public function nuevo(string $seccion)
    {
        $s = AdminSecciones::obtener($seccion);

        return $this->formulario($s, null);
    }

    public function editar(string $seccion, int $id)
    {
        $s = AdminSecciones::obtener($seccion);
        $registro = $s['modelo']::findOrFail($id);

        return $this->formulario($s, $registro);
    }

    private function formulario(array $s, ?Model $registro)
    {
        $campos = collect($s['campos'])->map(function ($c) use ($registro) {
            $valor = $registro?->{$c['nombre']};
            if ($c['nombre'] === 'password') {
                $valor = '';                          // nunca se envía la contraseña
            } elseif ($c['tipo'] === 'checkbox') {
                $valor = $registro ? (bool) $valor : ($c['nombre'] === 'activo');  // una línea nueva empieza visible
            } elseif ($valor !== null) {
                $valor = (string) $valor;
            }

            return [
                'nombre' => $c['nombre'],
                'etiqueta' => $c['etiqueta'],
                'tipo' => $c['tipo'],
                'requerido' => ($c['requerido'] ?? false) && ! ($registro && $c['nombre'] === 'password'),
                'ayuda' => $c['ayuda'] ?? null,
                'opciones' => collect($c['opciones'] ?? [])->map(fn ($texto, $valor) => ['valor' => (string) $valor, 'texto' => $texto])->values(),
                'valor' => $valor ?? '',
            ];
        })->values();

        return $this->pagina('admin/formulario', [
            'secciones' => AdminSecciones::menu(),
            'seccion' => $this->resumen($s),
            'campos' => $campos,
            'registroId' => $registro?->getKey(),
        ]);
    }

    private function resumen(array $s): array
    {
        return ['slug' => $s['slug'], 'titulo' => $s['titulo'], 'singular' => $s['singular'], 'icono' => $s['icono']];
    }
}
