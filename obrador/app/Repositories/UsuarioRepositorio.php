<?php

namespace App\Repositories;

use App\Models\Usuario;

/**
 * Contrato de acceso a los usuarios de la tienda.
 */
interface UsuarioRepositorio
{
    /**
     * Devuelve todos los usuarios.
     *
     * @return array<int, Usuario>
     */
    public function todos(): array;

    /**
     * Busca un usuario por su correo.
     *
     * @param  string  $email  Correo electrónico.
     * @return Usuario|null El usuario, o null si no existe.
     */
    public function porEmail(string $email): ?Usuario;
}
