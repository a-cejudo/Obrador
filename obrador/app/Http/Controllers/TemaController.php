<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

/**
 * Gestiona la cookie del tema claro/oscuro.
 */
class TemaController extends Controller
{
    /**
     * Guarda, o borra, la cookie "theme" y vuelve al catálogo.
     *
     * Solo se aceptan "light", "dark" y "reset"; cualquier otro valor se
     * ignora para no guardar datos que escriba el usuario en la URL.
     *
     * @param  string  $valor  light, dark o reset.
     */
    public function cambiar(string $valor): RedirectResponse
    {
        $respuesta = redirect()->route('catalogo');

        if (in_array($valor, ['light', 'dark'], true)) {
            // 60 minutos * 24 horas * 30 días
            return $respuesta->withCookie(cookie('theme', $valor, 60 * 24 * 30));
        }

        if ($valor === 'reset') {
            return $respuesta->withCookie(cookie()->forget('theme'));
        }

        return $respuesta;
    }
}
