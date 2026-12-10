<?php

namespace Tests\Feature;

use Tests\Concerns\UsaProductosTemporales;
use Tests\TestCase;

/**
 * Pruebas de inicio de sesión y de acceso por roles.
 */
class AccesoTest extends TestCase
{
    use UsaProductosTemporales;

    public function test_un_visitante_es_enviado_al_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_un_cliente_recibe_403_en_el_panel(): void
    {
        $this->conRol('customer')->get('/admin')->assertForbidden();
    }

    public function test_el_administrador_entra_en_el_panel(): void
    {
        $this->conRol('admin')->get('/admin')->assertOk()->assertSee('Administrador');
    }

    public function test_el_login_correcto_guarda_el_usuario_en_sesion(): void
    {
        $this->post('/login', ['email' => 'admin@obrador.test', 'password' => 'Admin123!'])
            ->assertRedirect(route('catalogo'))
            ->assertSessionHas('usuario.rol', 'admin');
    }

    public function test_el_login_con_clave_incorrecta_falla(): void
    {
        $this->post('/login', ['email' => 'admin@obrador.test', 'password' => 'mal'])
            ->assertSessionHasErrors('email');
    }

    public function test_cerrar_sesion_vacia_el_carrito_y_el_usuario(): void
    {
        $this->withSession(['carrito' => [1 => 2], 'usuario' => ['rol' => 'customer']])
            ->post('/logout')
            ->assertRedirect(route('catalogo'))
            ->assertSessionMissing('carrito')
            ->assertSessionMissing('usuario');
    }
}
