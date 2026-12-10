<?php

namespace App\Http\Controllers;

use App\Repositories\UsuarioRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Inicio y cierre de sesión (autenticación manual contra el repositorio).
 */
class LoginController extends Controller
{
    /**
     * @param  UsuarioRepositorio  $usuarios  Repositorio inyectado por Laravel.
     */
    public function __construct(private UsuarioRepositorio $usuarios)
    {
    }

    /**
     * Muestra el formulario de acceso.
     */
    public function mostrar()
    {
        return view('auth.login');
    }

    /**
     * Comprueba las credenciales y guarda el usuario en la sesión.
     *
     * Se usa el mismo mensaje para "correo desconocido" y "clave incorrecta":
     * así no se revela qué correos existen.
     *
     * @param  Request  $request  Debe incluir email y password.
     */
    public function entrar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $usuario = $this->usuarios->porEmail($datos['email']);

        if ($usuario === null || ! $usuario->claveCorrecta($datos['password'])) {
            return back()->withErrors(['email' => 'Correo o contraseña incorrectos.'])->onlyInput('email');
        }

        $request->session()->regenerate();   // evita la fijación de sesión
        session(['usuario' => [
            'email' => $usuario->email,
            'nombre' => $usuario->nombre,
            'rol' => $usuario->rol->value,
        ]]);

        return redirect()->intended(route('catalogo'))->with('ok', 'Has iniciado sesión.');
    }

    /**
     * Cierra la sesión: la invalida (vacía carrito y usuario) y renueva el token CSRF.
     *
     * @param  Request  $request  Petición actual.
     */
    public function salir(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalogo')->with('ok', 'Sesión cerrada.');
    }
}
