<?php

namespace App\Http\Controllers\Acciones;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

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
    // L3: formulario "¿Olvidaste tu contraseña?"
    public function olvide(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Escribe un correo válido.',
        ]);

        // Envía el correo solo si el usuario existe.
        // Si el servidor de correo falla, se anota en storage/logs/laravel.log (y la página no se rompe).
        try {
            Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            Log::error('No se pudo enviar el correo para cambiar la contraseña: '.$e->getMessage());
        }

        // Siempre el mismo mensaje, para que nadie pueda averiguar qué correos están registrados.
        return $this->accion('/olvide-contrasena', [
            'mensaje' => 'Si el correo está registrado, te enviamos un enlace para cambiar tu contraseña. Revisa tu bandeja de entrada.',
        ]);
    }

    // L3: formulario "Nueva contraseña"
    public function restablecer(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Escribe tu nueva contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $estado = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $usuario, string $password) {
                $usuario->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                // Cierra las sesiones abiertas con la contraseña vieja.
                $usuario->tokens()->delete();
            }
        );

        if ($estado === Password::PASSWORD_RESET) {
            return $this->accion('/login', [
                'mensaje' => 'Tu contraseña se cambió. Ya puedes entrar con la nueva.',
            ]);
        }

        return $this->accion('/olvide-contrasena', [
            'error' => 'El enlace no es válido o ya venció. Pide uno nuevo.',
        ]);
    }
}
