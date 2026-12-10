<?php

namespace Tests\Concerns;

use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;

/**
 * Hace que la aplicación use un archivo JSON temporal en lugar de
 * storage/app/productos.json, para que las pruebas no toquen los datos reales.
 *
 * Gracias a la interfaz ProductoRepositorio y a la inyección de dependencias,
 * basta con cambiar el "bind" dentro de la prueba.
 */
trait UsaProductosTemporales
{
    private string $ruta;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ruta = sys_get_temp_dir() . '/obrador_productos_' . uniqid() . '.json';
        $this->app->bind(ProductoRepositorio::class, fn () => new JsonProductoRepositorio($this->ruta));
    }

    protected function tearDown(): void
    {
        @unlink($this->ruta);
        parent::tearDown();
    }

    /** Simula una sesión iniciada con el rol indicado. */
    private function conRol(string $rol): static
    {
        return $this->withSession(['usuario' => [
            'email' => 'prueba@obrador.test', 'nombre' => 'Prueba', 'rol' => $rol,
        ]]);
    }
}
