<?php

namespace App\Http\Controllers\Paginas;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puente\Responde;

class CuentaController extends Controller
{
    use Responde;

    // Página /login → Spring muestra templates/login.html
    public function login()
    {
        return $this->pagina('login');
    }

    // Página /registro → Spring muestra templates/registro.html
    public function registro()
    {
        return $this->pagina('registro');
    }
}