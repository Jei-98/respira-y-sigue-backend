<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CuentaController extends Controller
{
    use Responde;

    // Formulario de "Entrar"
    public function login(Request $request)
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Escribe un correo válido.',
            'password.required' => 'Escribe tu contraseña.',
        ]);

        $usuario = User::where('email', $datos['email'])->first();

        if (! $usuario || ! Hash::check($datos['password'], $usuario->password)) {
            return $this->accion('/login', ['error' => 'El correo o la contraseña son incorrectos.']);
        }

        return $this->accion(
            '/dashboard',
            ['mensaje' => '¡Hola, '.$usuario->name.'!'],
            ['token' => $usuario->createToken('web')->plainTextToken],
        );
    }

    // Formulario de "Registrarse"
    public function registro(Request $request)
    {
        // Si falla la validación, Laravel responde 422 y Spring vuelve al formulario con ${errores}.
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Escribe tu nombre.',
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Escribe un correo válido.',
            'email.unique' => 'Ya existe una cuenta con ese correo.',
            'password.required' => 'Escribe una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
        ]);

        return $this->accion(
            '/dashboard',
            ['mensaje' => '¡Bienvenido a Respira y Sigue!'],
            ['token' => $usuario->createToken('web')->plainTextToken],
        );
    }

    // Botón "Salir"
    public function logout(Request $request)
    {
        $request->user('sanctum')?->currentAccessToken()?->delete();

        return $this->accion('/', ['mensaje' => 'Cerraste sesión. ¡Hasta pronto!'], ['cerrarSesion' => true]);
    }
}