<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\UsuarioRepositorio;

/**
 * Panel de administración (zona protegida con role:admin).
 */
class PanelController extends Controller
{
    /**
     * @param  UsuarioRepositorio  $usuarios  Repositorio inyectado por Laravel.
     */
    public function __construct(private UsuarioRepositorio $usuarios)
    {
    }

    /**
     * Muestra la lista de usuarios registrados.
     */
    public function index()
    {
        return view('admin.panel', ['usuarios' => $this->usuarios->todos()]);
    }
}
