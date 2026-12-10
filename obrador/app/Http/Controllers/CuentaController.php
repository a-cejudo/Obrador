<?php

namespace App\Http\Controllers;

/**
 * Página "Mi cuenta" del usuario que ha iniciado sesión.
 */
class CuentaController extends Controller
{
    /**
     * Muestra los datos del usuario guardados en la sesión.
     */
    public function index()
    {
        return view('cuenta.index', ['usuario' => session('usuario')]);
    }
}
