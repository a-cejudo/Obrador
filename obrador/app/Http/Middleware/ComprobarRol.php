<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Portero de rutas: solo deja pasar a los usuarios con alguno de los roles indicados.
 *
 * Uso en rutas: ->middleware('role:admin') o ->middleware('role:admin,customer').
 */
class ComprobarRol
{
    /**
     * @param  Request  $request  Petición entrante.
     * @param  Closure  $next  Siguiente paso de la cadena.
     * @param  string  ...$roles  Roles permitidos.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->session()->get('usuario');

        if ($usuario === null) {
            return redirect()->guest(route('login'));   // sin sesión → al login
        }

        if (! in_array($usuario['rol'], $roles, true)) {
            abort(403);                                  // con otro rol → prohibido
        }

        return $next($request);
    }
}
