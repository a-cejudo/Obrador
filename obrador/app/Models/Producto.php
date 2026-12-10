<?php

namespace App\Models;

/**
 * Un producto del catálogo del Obrador Navideño.
 *
 * Es inmutable (propiedades readonly): para cambiar un producto se modifica
 * la fila del repositorio y se vuelve a crear el objeto al leerla.
 */
final class Producto
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $categoria,
        public readonly float $precio,
        public readonly int $stock,
        public readonly int $pesoG,
    ) {
    }

    /**
     * Crea un producto a partir de una fila del archivo de datos.
     *
     * Es el único sitio donde se construye un Producto desde datos crudos,
     * así los tipos (int, float) se convierten siempre igual.
     *
     * @param  array<string, mixed>  $fila  Fila con id, nombre, categoria, precio, stock y peso_g.
     */
    public static function desdeArray(array $fila): self
    {
        return new self(
            (int) $fila['id'], $fila['nombre'], $fila['categoria'],
            (float) $fila['precio'], (int) $fila['stock'], (int) $fila['peso_g'],
        );
    }

    /**
     * Ruta pública de la imagen: product-ID.svg, o una por defecto si no existe.
     */
    public function imagen(): string
    {
        return file_exists(public_path("img/product-{$this->id}.svg"))
            ? "img/product-{$this->id}.svg"
            : 'img/product-1.svg';
    }

    /**
     * Precio con coma decimal y símbolo, p. ej. "4,50 €".
     */
    public function precioFormateado(): string
    {
        return number_format($this->precio, 2, ',', '.') . ' €';
    }

    /**
     * Indica si ya no quedan unidades.
     */
    public function estaAgotado(): bool
    {
        return $this->stock <= 0;
    }
}
