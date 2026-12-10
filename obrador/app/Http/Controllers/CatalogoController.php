<?php

namespace App\Http\Controllers;

use App\Repositories\ProductoRepositorio;

/**
 * Catálogo público: listado de productos y página de agotados.
 */
class CatalogoController extends Controller
{
    /**
     * @param  ProductoRepositorio  $productos  Repositorio inyectado por Laravel.
     */
    public function __construct(private ProductoRepositorio $productos)
    {
    }

    /**
     * Muestra todos los productos del catálogo.
     */
    public function index()
    {
        // Pide los datos al REPOSITORIO y se los entrega a la VISTA
        return view('catalogo.index', ['productos' => $this->productos->todos()]);
    }

    /**
     * Muestra los productos sin stock.
     */
    public function agotados()
    {
        return view('catalogo.agotados', ['productos' => $this->productos->agotados()]);
    }
}
