<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validación del formulario de productos (alta y edición).
 */
class ProductoRequest extends FormRequest
{
    /**
     * El acceso ya lo controla el middleware role:admin en las rutas.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación de los cinco campos del producto.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'categoria' => ['required', 'string', 'max:60'],
            'precio' => ['required', 'numeric', 'between:0,999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'peso_g' => ['required', 'integer', 'min:1'],
        ];
    }
}
