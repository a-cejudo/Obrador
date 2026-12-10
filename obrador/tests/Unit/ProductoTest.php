<?php

namespace Tests\Unit;

use App\Enums\Rol;
use App\Models\Producto;
use PHPUnit\Framework\TestCase;

/**
 * Pruebas unitarias de las reglas del modelo y de la enumeración (sin arrancar Laravel).
 */
class ProductoTest extends TestCase
{
    public function test_precio_formateado_usa_coma_y_simbolo(): void
    {
        $producto = new Producto(1, 'Prueba', 'Dulce', 1234.5, 3, 100);

        $this->assertSame('1.234,50 €', $producto->precioFormateado());
    }

    public function test_esta_agotado_con_stock_cero(): void
    {
        $this->assertTrue((new Producto(1, 'A', 'B', 1.0, 0, 10))->estaAgotado());
        $this->assertFalse((new Producto(1, 'A', 'B', 1.0, 1, 10))->estaAgotado());
    }

    public function test_desde_array_convierte_los_tipos(): void
    {
        $producto = Producto::desdeArray([
            'id' => '7', 'nombre' => 'Turrón', 'categoria' => 'Turrón',
            'precio' => '6.9', 'stock' => '10', 'peso_g' => '250',
        ]);

        $this->assertSame(7, $producto->id);
        $this->assertSame(6.9, $producto->precio);
        $this->assertSame(250, $producto->pesoG);
    }

    public function test_etiquetas_de_rol(): void
    {
        $this->assertSame('Administrador', Rol::Admin->etiqueta());
        $this->assertSame('Cliente', Rol::Cliente->etiqueta());
    }
}
