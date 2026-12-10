<?php

namespace Tests\Feature;

use Tests\Concerns\UsaProductosTemporales;
use Tests\TestCase;

/**
 * Pruebas del catálogo público y de la página de agotados.
 */
class CatalogoTest extends TestCase
{
    use UsaProductosTemporales;

    public function test_el_catalogo_muestra_los_productos_iniciales(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Mantecados de canela')
            ->assertSee('Turrón de Jijona');
    }

    public function test_el_catalogo_muestra_el_precio_con_coma_decimal(): void
    {
        $this->get('/')->assertOk()->assertSee('4,50 €');
    }

    public function test_agotados_solo_lista_los_productos_sin_stock(): void
    {
        $this->get('/agotados')
            ->assertOk()
            ->assertSee('Polvorones de almendra')
            ->assertDontSee('Roscos de vino');
    }

    public function test_un_tema_no_valido_no_crea_la_cookie(): void
    {
        $this->get('/tema/rojo')->assertRedirect('/')->assertCookieMissing('theme');
    }
}
