<?php

namespace App\Repositories;

use App\Models\Producto;

/**
 * Contrato de acceso a los productos.
 *
 * Los controladores dependen de esta interfaz y no de dónde se guardan los
 * datos (JSON hoy, base de datos en la UA 7).
 */
interface ProductoRepositorio
{
    /**
     * Devuelve todos los productos del catálogo.
     *
     * @return array<int, Producto>
     */
    public function todos(): array;

    /**
     * Busca un producto por su id.
     *
     * @param  int  $id  Identificador del producto.
     * @return Producto|null El producto, o null si no existe.
     */
    public function buscar(int $id): ?Producto;

    /**
     * Devuelve los productos sin stock.
     *
     * @return array<int, Producto>
     */
    public function agotados(): array;

    /**
     * Crea un producto nuevo y lo devuelve (con su id).
     *
     * @param  array<string, mixed>  $datos  nombre, categoria, precio, stock y peso_g.
     */
    public function crear(array $datos): Producto;

    /**
     * Cambia los datos de un producto existente.
     *
     * @param  int  $id  Identificador del producto.
     * @param  array<string, mixed>  $datos  Campos a modificar.
     */
    public function actualizar(int $id, array $datos): void;

    /**
     * Elimina un producto.
     *
     * @param  int  $id  Identificador del producto.
     */
    public function eliminar(int $id): void;
}
