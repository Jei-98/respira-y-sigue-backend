<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    use Responde;

    // L5: formulario de "Mi perfil"
    public function actualizar(Request $request)
    {
        $usuario = $request->user();

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // "sometimes": solo se valida si el formulario envía ese campo
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:users,email,'.$usuario->id],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
            'genero' => ['nullable', 'in:Masculino,Femenino,Otro'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Escribe tu nombre.',
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Escribe un correo válido.',
            'email.unique' => 'Ese correo ya lo usa otra cuenta.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento no es válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'genero.in' => 'Elige un género de la lista.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario->name = $datos['name'];

        // Solo se cambia lo que el formulario envió.
        if ($request->has('email')) {
            $usuario->email = $datos['email'];
        }
        if ($request->has('fecha_nacimiento')) {
            $usuario->fecha_nacimiento = $datos['fecha_nacimiento'] ?? null;
        }
        if ($request->has('genero')) {
            $usuario->genero = $datos['genero'] ?? null;
        }
        // Si la contraseña viene vacía, no se cambia.
        if (! empty($datos['password'])) {
            $usuario->password = Hash::make($datos['password']);
        }

        $usuario->save();

        return $this->accion('/perfil', ['mensaje' => 'Perfil actualizado correctamente.']);
    }
}