<?php

namespace App\Support;

use App\Models\Ejercicio;
use App\Models\Frase;
use App\Models\LineaAyuda;
use App\Models\Recurso;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Qué se puede administrar y cómo.
 *
 * Cada sección dice: qué modelo (tabla) usa, qué columnas se ven en la lista,
 * qué campos tiene el formulario y qué reglas de validación aplican.
 * Las páginas y las acciones del administrador leen todo de aquí, así que
 * para administrar una tabla nueva basta con agregar una sección.
 */
class AdminSecciones
{
    public const DIAS = [0 => 'Domingo', 1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado'];

    public const CATEGORIAS = ['respiracion' => 'Respiración', 'relajacion' => 'Relajación', 'mindfulness' => 'Mindfulness', 'meditacion' => 'Meditación'];

    public const TIPOS_RECURSO = ['articulo' => 'Artículo', 'lectura' => 'Lectura', 'video' => 'Video', 'audio' => 'Audio'];

    public const ANIMOS = [1 => '1 - Muy mal', 2 => '2 - Mal', 3 => '3 - Regular', 4 => '4 - Bien', 5 => '5 - Muy bien'];

    /** Todas las secciones, en el orden en que aparecen en el menú. */
    public static function todas(): array
    {
        return [
            'usuarios' => [
                'titulo' => 'Usuarios',
                'singular' => 'usuario',
                'icono' => '👥',
                'modelo' => User::class,
                'buscarEn' => ['name', 'email'],
                'columnas' => ['name' => 'Nombre', 'email' => 'Correo', 'es_admin' => 'Administrador', 'created_at' => 'Registrado'],
                'campos' => [
                    ['nombre' => 'name', 'etiqueta' => 'Nombre', 'tipo' => 'text', 'requerido' => true],
                    ['nombre' => 'email', 'etiqueta' => 'Correo', 'tipo' => 'email', 'requerido' => true],
                    ['nombre' => 'password', 'etiqueta' => 'Contraseña', 'tipo' => 'password', 'ayuda' => 'Mínimo 8 caracteres. Al editar, déjala vacía para no cambiarla.'],
                    ['nombre' => 'es_admin', 'etiqueta' => 'Es administrador', 'tipo' => 'checkbox'],
                ],
            ],
            'ejercicios' => [
                'titulo' => 'Ejercicios',
                'singular' => 'ejercicio',
                'icono' => '🫁',
                'modelo' => Ejercicio::class,
                'buscarEn' => ['titulo', 'descripcion'],
                'columnas' => ['titulo' => 'Título', 'categoria' => 'Categoría', 'duracion_minutos' => 'Minutos'],
                'campos' => [
                    ['nombre' => 'titulo', 'etiqueta' => 'Título', 'tipo' => 'text', 'requerido' => true],
                    ['nombre' => 'categoria', 'etiqueta' => 'Categoría', 'tipo' => 'select', 'requerido' => true, 'opciones' => self::CATEGORIAS],
                    ['nombre' => 'descripcion', 'etiqueta' => 'Descripción corta', 'tipo' => 'textarea', 'requerido' => true],
                    ['nombre' => 'instrucciones', 'etiqueta' => 'Instrucciones (un paso por línea)', 'tipo' => 'textarea', 'requerido' => true],
                    ['nombre' => 'duracion_minutos', 'etiqueta' => 'Duración en minutos', 'tipo' => 'number'],
                ],
            ],
            'recursos' => [
                'titulo' => 'Recursos',
                'singular' => 'recurso',
                'icono' => '📚',
                'modelo' => Recurso::class,
                'buscarEn' => ['titulo', 'descripcion', 'etiquetas'],
                'columnas' => ['icono' => 'Ícono', 'titulo' => 'Título', 'tipo' => 'Tipo', 'minutos_lectura' => 'Minutos'],
                'campos' => [
                    ['nombre' => 'titulo', 'etiqueta' => 'Título', 'tipo' => 'text', 'requerido' => true],
                    ['nombre' => 'tipo', 'etiqueta' => 'Tipo', 'tipo' => 'select', 'requerido' => true, 'opciones' => self::TIPOS_RECURSO],
                    ['nombre' => 'icono', 'etiqueta' => 'Ícono (un emoji)', 'tipo' => 'text', 'ayuda' => 'Por ejemplo 📄, 🎬 o 🎧. Si lo dejas vacío se usa 📄.'],
                    ['nombre' => 'descripcion', 'etiqueta' => 'Descripción corta', 'tipo' => 'text', 'requerido' => true],
                    ['nombre' => 'contenido', 'etiqueta' => 'Contenido', 'tipo' => 'textarea', 'ayuda' => 'El texto completo del artículo o la lectura.'],
                    ['nombre' => 'url', 'etiqueta' => 'Enlace (video o página externa)', 'tipo' => 'url', 'ayuda' => 'Los videos de YouTube se muestran dentro de la app.'],
                    ['nombre' => 'minutos_lectura', 'etiqueta' => 'Minutos de lectura', 'tipo' => 'number'],
                    ['nombre' => 'etiquetas', 'etiqueta' => 'Etiquetas (separadas por coma)', 'tipo' => 'text', 'ayuda' => 'Ayudan a la búsqueda: estrés, sueño, ansiedad…'],
                    ['nombre' => 'animo_sugerido', 'etiqueta' => 'Recomendar cuando el ánimo sea', 'tipo' => 'select', 'opciones' => self::ANIMOS],
                ],
            ],
            'frases' => [
                'titulo' => 'Frases del día',
                'singular' => 'frase',
                'femenino' => true,
                'icono' => '💭',
                'modelo' => Frase::class,
                'buscarEn' => ['texto'],
                'columnas' => ['dia_semana' => 'Día', 'texto' => 'Frase'],
                'campos' => [
                    ['nombre' => 'dia_semana', 'etiqueta' => 'Día de la semana', 'tipo' => 'select', 'requerido' => true, 'opciones' => self::DIAS, 'ayuda' => 'Solo puede haber una frase por día.'],
                    ['nombre' => 'texto', 'etiqueta' => 'Frase', 'tipo' => 'text', 'requerido' => true],
                ],
            ],
            'lineas-ayuda' => [
                'titulo' => 'Líneas de ayuda',
                'singular' => 'línea de ayuda',
                'femenino' => true,
                'icono' => '🆘',
                'modelo' => LineaAyuda::class,
                'buscarEn' => ['nombre', 'telefono'],
                'columnas' => ['orden' => 'Orden', 'nombre' => 'Nombre', 'telefono' => 'Teléfono', 'activo' => 'Visible'],
                'campos' => [
                    ['nombre' => 'nombre', 'etiqueta' => 'Nombre', 'tipo' => 'text', 'requerido' => true],
                    ['nombre' => 'telefono', 'etiqueta' => 'Teléfono', 'tipo' => 'text', 'requerido' => true],
                    ['nombre' => 'descripcion', 'etiqueta' => 'Descripción', 'tipo' => 'textarea', 'requerido' => true],
                    ['nombre' => 'url', 'etiqueta' => 'Página web', 'tipo' => 'url'],
                    ['nombre' => 'orden', 'etiqueta' => 'Orden (menor número = aparece primero)', 'tipo' => 'number'],
                    ['nombre' => 'activo', 'etiqueta' => 'Visible en la página de ayuda', 'tipo' => 'checkbox'],
                ],
            ],
        ];
    }

    /** Una sección, o error 404 si no existe. */
    public static function obtener(string $slug): array
    {
        $secciones = self::todas();
        abort_unless(isset($secciones[$slug]), 404);

        return ['slug' => $slug] + $secciones[$slug];
    }

    /** Lista corta de secciones para el menú del administrador. */
    public static function menu(): array
    {
        return collect(self::todas())
            ->map(fn ($s, $slug) => ['slug' => $slug, 'titulo' => $s['titulo'], 'icono' => $s['icono']])
            ->values()
            ->all();
    }

    /** Reglas de validación de cada sección. $registro = null al crear. */
    public static function reglas(string $slug, ?Model $registro): array
    {
        $id = $registro?->getKey();

        return match ($slug) {
            'usuarios' => [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
                // Al crear es obligatoria; al editar, vacía = no se cambia
                'password' => [$registro ? 'nullable' : 'required', 'string', 'min:8'],
            ],
            'ejercicios' => [
                'titulo' => ['required', 'string', 'max:255'],
                'categoria' => ['required', Rule::in(array_keys(self::CATEGORIAS))],
                'descripcion' => ['required', 'string', 'max:2000'],
                'instrucciones' => ['required', 'string', 'max:5000'],
                'duracion_minutos' => ['nullable', 'integer', 'min:1', 'max:180'],
            ],
            'recursos' => [
                'titulo' => ['required', 'string', 'max:255'],
                'tipo' => ['required', Rule::in(array_keys(self::TIPOS_RECURSO))],
                'icono' => ['nullable', 'string', 'max:16'],
                'descripcion' => ['required', 'string', 'max:255'],
                'contenido' => ['nullable', 'string', 'max:20000'],
                'url' => ['nullable', 'url', 'max:255'],
                'minutos_lectura' => ['nullable', 'integer', 'min:1', 'max:600'],
                'etiquetas' => ['nullable', 'string', 'max:255'],
                'animo_sugerido' => ['nullable', 'integer', 'between:1,5'],
            ],
            'frases' => [
                'dia_semana' => ['required', 'integer', 'between:0,6', Rule::unique('frases', 'dia_semana')->ignore($id)],
                'texto' => ['required', 'string', 'max:255'],
            ],
            'lineas-ayuda' => [
                'nombre' => ['required', 'string', 'max:255'],
                'telefono' => ['required', 'string', 'max:40'],
                'descripcion' => ['required', 'string', 'max:2000'],
                'url' => ['nullable', 'url', 'max:255'],
                'orden' => ['nullable', 'integer', 'min:0', 'max:999'],
            ],
        };
    }

    /** Mensajes de error en español. */
    public static function mensajes(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'email' => 'Escribe un correo válido.',
            'url' => 'Escribe un enlace completo, que empiece por https://',
            'integer' => 'Escribe un número entero.',
            // min, max y between cambian según el tipo de dato (texto o número)
            'min' => ['string' => 'Debe tener al menos :min caracteres.', 'numeric' => 'El número mínimo es :min.', 'array' => 'Elige al menos :min.', 'file' => 'Archivo muy pequeño.'],
            'max' => ['string' => 'Puede tener máximo :max caracteres.', 'numeric' => 'El número máximo es :max.', 'array' => 'Elige máximo :max.', 'file' => 'Archivo muy grande.'],
            'between' => ['string' => 'Elige un valor válido.', 'numeric' => 'Elige un valor entre :min y :max.', 'array' => 'Elige un valor válido.', 'file' => 'Archivo no válido.'],
            'in' => 'Elige una opción de la lista.',
            'unique' => 'Ese valor ya existe en otro registro.',
            'email.unique' => 'Ya existe un usuario con ese correo.',
            'dia_semana.unique' => 'Ese día ya tiene una frase. Edítala en lugar de crear otra.',
        ];
    }

    /** Texto que se ve en la lista para un valor (Sí/No, fechas, nombres de categoría…). */
    public static function mostrar(string $campo, mixed $valor): string
    {
        if ($valor === null || $valor === '') {
            return '—';
        }

        return match (true) {
            in_array($campo, ['es_admin', 'activo'], true) => $valor ? 'Sí' : 'No',
            $campo === 'categoria' => self::CATEGORIAS[$valor] ?? (string) $valor,
            $campo === 'tipo' => self::TIPOS_RECURSO[$valor] ?? (string) $valor,
            $campo === 'dia_semana' => self::DIAS[(int) $valor] ?? (string) $valor,
            $valor instanceof \DateTimeInterface => $valor->format('d/m/Y'),
            default => Str::limit((string) $valor, 70),
        };
    }
}
