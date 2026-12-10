<?php

namespace App\Repositories;

use App\Enums\Rol;
use App\Models\Usuario;

/**
 * Usuarios de prueba definidos en el propio código (los del RA4).
 */
class ArrayUsuarioRepositorio implements UsuarioRepositorio
{
    /**
     * @return array<int, Usuario>
     */
    public function todos(): array
    {
        return [
            new Usuario('admin@obrador.test', 'Admin Obrador', Rol::Admin,
                '$2y$10$y7EbJreE6jpa/H8BvcKNXOBbR4drusbxqFdwRDHaxIMUSFuFgOmRK'),
            new Usuario('cliente@obrador.test', 'Lucía Cliente', Rol::Cliente,
                '$2y$10$FCAInQDXrpTfR5aOYjDXP.wRdqOZXS0yph810RJ5k5ocJhG8te5Zq'),
        ];
    }

    /**
     * @param  string  $email  Correo electrónico.
     * @return Usuario|null El usuario, o null si no existe.
     */
    public function porEmail(string $email): ?Usuario
    {
        foreach ($this->todos() as $usuario) {
            if ($usuario->email === $email) {
                return $usuario;
            }
        }

        return null;
    }
}
