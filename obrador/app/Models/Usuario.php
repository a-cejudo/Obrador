<?php

namespace App\Models;

use App\Enums\Rol;
use Illuminate\Support\Facades\Hash;

/**
 * Un usuario de la tienda.
 *
 * El hash de la contraseña es privado (encapsulación): desde fuera solo se
 * puede preguntar si una clave es correcta, nunca leer el hash.
 */
final class Usuario
{
    public function __construct(
        public readonly string $email,
        public readonly string $nombre,
        public readonly Rol $rol,
        private readonly string $hash,
    ) {
    }

    /**
     * Comprueba una contraseña en claro contra el hash guardado.
     *
     * @param  string  $clave  Contraseña escrita por la persona.
     */
    public function claveCorrecta(string $clave): bool
    {
        return Hash::check($clave, $this->hash);
    }

    /**
     * Indica si el usuario tiene rol de administrador.
     */
    public function esAdmin(): bool
    {
        return $this->rol === Rol::Admin;
    }
}
