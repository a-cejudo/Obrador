<?php

namespace Tests\Feature;

use App\Repositories\ProductoRepositorio;
use Tests\Concerns\UsaProductosTemporales;
use Tests\TestCase;

/**
 * Pruebas de las funciones de administrador: crear (A1), eliminar (A2) y editar (A3).
 */
class AdminProductosTest extends TestCase
{
    use UsaProductosTemporales;

    /** @return array<string, mixed> */
    private function datosValidos(array $cambios = []): array
    {
        return array_merge([
            'nombre' => 'Alfajores de Medina',
            'categoria' => 'Dulce',
            'precio' => '7.25',
            'stock' => 4,
            'peso_g' => 250,
        ], $cambios);
    }

    public function test_un_cliente_no_puede_crear_productos(): void
    {
        $this->conRol('customer')->get('/admin/productos/create')->assertForbidden();
        $this->conRol('customer')->post('/admin/productos', $this->datosValidos())->assertForbidden();
    }

    public function test_el_administrador_crea_un_producto_valido(): void
    {
        $antes = count(app(ProductoRepositorio::class)->todos());

        $this->conRol('admin')->post('/admin/productos', $this->datosValidos())
            ->assertRedirect(route('admin.productos.index'))
            ->assertSessionHas('ok');

        $productos = app(ProductoRepositorio::class)->todos();
        $this->assertCount($antes + 1, $productos);
        $this->assertSame(9, end($productos)->id);
        $this->get('/')->assertSee('Alfajores de Medina');
    }

    public function test_un_precio_no_numerico_no_se_guarda(): void
    {
        $antes = count(app(ProductoRepositorio::class)->todos());

        $this->conRol('admin')->post('/admin/productos', $this->datosValidos(['precio' => 'abc']))
            ->assertSessionHasErrors('precio');

        $this->assertCount($antes, app(ProductoRepositorio::class)->todos());
    }

    public function test_eliminar_quita_el_producto_del_catalogo(): void
    {
        $this->conRol('admin')->delete('/admin/productos/1')
            ->assertRedirect(route('admin.productos.index'));

        $this->assertNull(app(ProductoRepositorio::class)->buscar(1));
        // La primera petición consume el mensaje flash (que nombra el producto borrado)
        $this->get('/');
        $this->get('/')->assertDontSee('Mantecados de canela');
        $this->assertCount(7, app(ProductoRepositorio::class)->todos());
    }

    public function test_eliminar_un_producto_inexistente_da_404(): void
    {
        $this->conRol('admin')->delete('/admin/productos/999')->assertNotFound();
    }

    public function test_editar_cambia_solo_la_fila_indicada(): void
    {
        $this->conRol('admin')
            ->put('/admin/productos/4', $this->datosValidos([
                'nombre' => 'Polvorones de almendra', 'categoria' => 'Polvorón',
                'precio' => '5.20', 'stock' => 10, 'peso_g' => 350,
            ]))
            ->assertRedirect(route('admin.productos.index'));

        $repo = app(ProductoRepositorio::class);
        $this->assertSame(10, $repo->buscar(4)->stock);
        $this->assertSame(12, $repo->buscar(1)->stock);   // las demás filas no cambian
        $this->assertSame([], app(ProductoRepositorio::class)->agotados());
    }

    public function test_un_stock_negativo_no_modifica_nada(): void
    {
        $this->conRol('admin')
            ->put('/admin/productos/4', $this->datosValidos(['stock' => -3]))
            ->assertSessionHasErrors('stock');

        $this->assertSame(0, app(ProductoRepositorio::class)->buscar(4)->stock);
    }
}
