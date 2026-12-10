<?php

namespace Tests\Feature;

use Tests\Concerns\UsaProductosTemporales;
use Tests\TestCase;

/**
 * Pruebas del carrito guardado en la sesión.
 */
class CarritoTest extends TestCase
{
    use UsaProductosTemporales;

    public function test_anadir_guarda_el_producto_en_la_sesion(): void
    {
        $this->post('/carrito/anadir', ['producto_id' => 1, 'cantidad' => 2])
            ->assertSessionHas('carrito', [1 => 2])
            ->assertSessionHas('ok');
    }

    public function test_no_se_puede_superar_el_stock(): void
    {
        // El producto 6 (bombones con licor) tiene 2 unidades
        $this->post('/carrito/anadir', ['producto_id' => 6, 'cantidad' => 3])
            ->assertSessionHas('error')
            ->assertSessionMissing('carrito');
    }

    public function test_el_stock_cuenta_lo_que_ya_hay_en_el_carrito(): void
    {
        $this->withSession(['carrito' => [6 => 2]])
            ->post('/carrito/anadir', ['producto_id' => 6, 'cantidad' => 1])
            ->assertSessionHas('error')
            ->assertSessionHas('carrito', [6 => 2]);
    }

    public function test_un_producto_inexistente_da_404(): void
    {
        $this->post('/carrito/anadir', ['producto_id' => 999, 'cantidad' => 1])->assertNotFound();
    }

    public function test_vaciar_elimina_el_carrito(): void
    {
        $this->withSession(['carrito' => [1 => 2]])
            ->post('/carrito/vaciar')
            ->assertSessionMissing('carrito');
    }

    public function test_un_producto_eliminado_no_rompe_el_carrito(): void
    {
        $this->withSession(['carrito' => [999 => 1, 1 => 2]])
            ->get('/carrito')
            ->assertOk()
            ->assertSee('Mantecados de canela')
            ->assertSessionHas('carrito', [1 => 2]);
    }
}
