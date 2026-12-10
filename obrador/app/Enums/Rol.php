<?php

namespace App\Enums;

/**
 * Roles posibles de un usuario de la tienda.
 *
 * Una enumeración evita escribir 'admin' o 'customer' a mano por el código:
 * un error tipográfico pasa a ser un error de PHP y no un fallo silencioso.
 */
enum Rol: string
{
    case Admin = 'admin';
    case Cliente = 'customer';

    /**
     * Texto legible del rol para mostrarlo en las vistas.
     *
     * La regla de presentación vive aquí y no en la vista Blade.
     */
    public function etiqueta(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Cliente => 'Cliente',
        };
    }
}
