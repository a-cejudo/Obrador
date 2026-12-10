<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoRequest;
use App\Repositories\ProductoRepositorio;
use Illuminate\Http\RedirectResponse;

/**
 * Gestión de productos por el administrador: listar, crear, editar y eliminar.
 */
class ProductoController extends Controller
{
    /**
     * @param  ProductoRepositorio  $productos  Repositorio inyectado por Laravel.
     */
    public function __construct(private ProductoRepositorio $productos)
    {
    }

    /**
     * Lista todos los productos con sus acciones.
     */
    public function index()
    {
        return view('admin.productos.index', ['productos' => $this->productos->todos()]);
    }

    /**
     * Muestra el formulario de alta (función A1).
     */
    public function create()
    {
        return view('admin.productos.create');
    }

    /**
     * Guarda un producto nuevo con los datos ya validados (función A1).
     *
     * Tras guardar se redirige (patrón Post/Redirect/Get) para que recargar
     * la página no reenvíe el formulario y cree un duplicado.
     *
     * @param  ProductoRequest  $request  Datos validados del formulario.
     */
    public function store(ProductoRequest $request): RedirectResponse
    {
        $producto = $this->productos->crear($request->validated());

        return redirect()->route('admin.productos.index')
            ->with('ok', "Producto «{$producto->nombre}» creado.");
    }

    /**
     * Muestra el formulario de edición con los valores actuales (función A3).
     *
     * @param  int  $producto  Id del producto (parámetro de la ruta).
     */
    public function edit(int $producto)
    {
        $encontrado = $this->productos->buscar($producto);
        if ($encontrado === null) {
            abort(404);
        }

        return view('admin.productos.edit', ['producto' => $encontrado]);
    }

    /**
     * Actualiza un producto existente con los datos ya validados (función A3).
     *
     * @param  ProductoRequest  $request  Datos validados del formulario.
     * @param  int  $producto  Id del producto (parámetro de la ruta).
     */
    public function update(ProductoRequest $request, int $producto): RedirectResponse
    {
        $encontrado = $this->productos->buscar($producto);
        if ($encontrado === null) {
            abort(404);
        }

        $this->productos->actualizar($producto, $request->validated());

        return redirect()->route('admin.productos.index')
            ->with('ok', "Producto «{$encontrado->nombre}» actualizado.");
    }

    /**
     * Elimina un producto (función A2).
     *
     * @param  int  $producto  Id del producto (parámetro de la ruta).
     */
    public function destroy(int $producto): RedirectResponse
    {
        $encontrado = $this->productos->buscar($producto);
        if ($encontrado === null) {
            abort(404);
        }

        $this->productos->eliminar($producto);

        return redirect()->route('admin.productos.index')
            ->with('ok', "Producto «{$encontrado->nombre}» eliminado.");
    }
}
