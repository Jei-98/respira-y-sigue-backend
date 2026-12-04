<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;
use Illuminate\Http\Request;

class CuentaController extends Controller
{
    use Responde;

    // L2: página /login
    public function login()
    {
        return $this->pagina('login');
    }

    // L2: página /registro
    public function registro()
    {
        return $this->pagina('registro');
    }

    // L3: página /olvide-contrasena
    public function olvide()
    {
        return $this->pagina('olvide-contrasena');
    }

    // L3: página /restablecer?token=...&email=... (llega desde el enlace del correo)
    public function restablecer(Request $request)
    {
        return $this->pagina('restablecer', [
            'token' => $request->query('token'),
            'email' => $request->query('email'),
        ]);
    }
}