<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\Favorito;
use App\Models\User;
use App\Support\AdminSecciones;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * ADMINISTRADOR - acciones (POST). Solo entran usuarios con es_admin (middleware 'admin').
 *
 *   /api/acciones/admin/{seccion}               → crear
 *   /api/acciones/admin/{seccion}/{id}          → guardar cambios
 *   /api/acciones/admin/{seccion}/{id}/eliminar → eliminar
 */
class AdminController extends Controller
{
    use Responde;

    public function crear(Request $request, string $seccion)
    {
        $s = AdminSecciones::obtener($seccion);
        $registro = new $s['modelo'];

        $this->guardar($request, $seccion, $registro);

        return $this->accion("/admin/{$seccion}", ['mensaje' => $this->frase($s, 'creado').' correctamente.']);
    }

    public function actualizar(Request $request, string $seccion, int $id)
    {
        $s = AdminSecciones::obtener($seccion);
        $registro = $s['modelo']::findOrFail($id);

        // Un administrador no puede quitarse a sí mismo el permiso (se quedaría sin acceso)
        if ($seccion === 'usuarios' && $registro->is($request->user()) && ! $request->boolean('es_admin')) {
            return $this->accion("/admin/usuarios/{$id}/editar", ['error' => 'No puedes quitarte a ti mismo el permiso de administrador.']);
        }

        $this->guardar($request, $seccion, $registro);

        return $this->accion("/admin/{$seccion}", ['mensaje' => 'Cambios guardados.']);
    }

    public function eliminar(Request $request, string $seccion, int $id)
    {
        $s = AdminSecciones::obtener($seccion);
        $registro = $s['modelo']::findOrFail($id);

        if ($seccion === 'usuarios') {
            if ($registro->is($request->user())) {
                return $this->accion('/admin/usuarios', ['error' => 'No puedes eliminar tu propia cuenta desde aquí.']);
            }
            if ($registro->es_admin && User::where('es_admin', true)->count() <= 1) {
                return $this->accion('/admin/usuarios', ['error' => 'Debe quedar al menos un administrador.']);
            }
            $registro->tokens()->delete();   // cierra sus sesiones abiertas
        }

        // Los favoritos guardan solo el id: se borran a mano para no dejar huérfanos
        if (in_array($seccion, ['ejercicios', 'recursos'], true)) {
            Favorito::where('tipo', $seccion === 'ejercicios' ? 'ejercicio' : 'recurso')
                ->where('elemento_id', $registro->getKey())
                ->delete();
        }

        // Las tablas relacionadas (ánimo, tests, recordatorios, registros de ejercicios)
        // se borran solas gracias a cascadeOnDelete en las migraciones.
        $registro->delete();

        return $this->accion("/admin/{$seccion}", ['mensaje' => $this->frase($s, 'eliminado').'.']);
    }

    /** Valida y guarda los datos del formulario en el registro (nuevo o existente). */
    private function guardar(Request $request, string $seccion, Model $registro): void
    {
        $datos = $request->validate(AdminSecciones::reglas($seccion, $registro->exists ? $registro : null), AdminSecciones::mensajes());

        // Ajustes por sección
        if ($seccion === 'usuarios') {
            if (empty($datos['password'])) {
                unset($datos['password']);            // vacía al editar = no se cambia
            }
            $registro->forceFill(['es_admin' => $request->boolean('es_admin')]);
        }
        if ($seccion === 'recursos' && empty($datos['icono'])) {
            $datos['icono'] = '📄';
        }
        if ($seccion === 'lineas-ayuda') {
            $datos['orden'] = $datos['orden'] ?? 0;
            $datos['activo'] = $request->boolean('activo');   // casilla sin marcar = no llega
        }

        $registro->fill($datos)->save();

        // Si a otro usuario le cambian la contraseña, se cierran sus sesiones abiertas
        if ($seccion === 'usuarios' && isset($datos['password']) && $registro->wasChanged('password')
            && ! $registro->is($request->user())) {
            $registro->tokens()->delete();
        }
    }

    /** "Ejercicio creado" / "Frase creada": concuerda con el género de la sección. */
    private function frase(array $s, string $palabra): string
    {
        $palabra = ! empty($s['femenino']) ? substr($palabra, 0, -1).'a' : $palabra;

        return mb_strtoupper(mb_substr($s['singular'], 0, 1)).mb_substr($s['singular'], 1).' '.$palabra;
    }
}
