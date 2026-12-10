<?php

namespace App\Http\Controllers;

use App\Repositories\ProductoRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Carrito de la compra guardado en la sesión como [id_producto => cantidad].
 */
class CarritoController extends Controller
{
    /**
     * @param  ProductoRepositorio  $productos  Repositorio inyectado por Laravel.
     */
    public function __construct(private ProductoRepositorio $productos)
    {
    }

    /**
     * Muestra las líneas del carrito y el total.
     *
     * Los productos que ya no existen (p. ej. los eliminó un administrador)
     * se quitan del carrito en vez de provocar un error.
     */
    public function index()
    {
        $carrito = session('carrito', []);
        $lineas = [];
        $total = 0.0;

        foreach ($carrito as $id => $cantidad) {
            $producto = $this->productos->buscar((int) $id);
            if ($producto === null) {
                unset($carrito[$id]); // el producto ya no existe

                continue;
            }
            $subtotal = $producto->precio * $cantidad;
            $lineas[] = ['producto' => $producto, 'cantidad' => $cantidad, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        session(['carrito' => $carrito]);

        return view('carrito.index', compact('lineas', 'total'));
    }

    /**
     * Añade unidades de un producto al carrito guardado en la sesión.
     *
     * Valida los datos y rechaza la operación si la cantidad total en el
     * carrito superaría el stock disponible.
     *
     * @param  Request  $request  Debe incluir producto_id y cantidad.
     * @return RedirectResponse Vuelve a la página anterior con un mensaje flash.
     */
    public function anadir(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'integer'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $producto = $this->productos->buscar((int) $datos['producto_id']);
        if ($producto === null) {
            abort(404);
        }

        $carrito = session('carrito', []);
        // Se suma a lo que ya hay en el carrito: comparar solo la cantidad nueva
        // permitiría superar el stock con varias pulsaciones seguidas.
        $nueva = ($carrito[$producto->id] ?? 0) + $datos['cantidad'];

        if ($nueva > $producto->stock) {
            return back()->with('error', "No hay stock suficiente de {$producto->nombre}.");
        }

        $carrito[$producto->id] = $nueva;
        session(['carrito' => $carrito]);

        return back()->with('ok', "{$producto->nombre} añadido al carrito.");
    }

    /**
     * Vacía el carrito.
     *
     * @return RedirectResponse Redirige al carrito con un mensaje flash.
     */
    public function vaciar(): RedirectResponse
    {
        session()->forget('carrito');

        return redirect()->route('carrito')->with('ok', 'Carrito vaciado.');
    }
}
