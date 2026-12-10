@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <h1>Gestión de productos</h1>
    <p><a class="button" href="{{ route('admin.productos.create') }}">Nuevo producto</a></p>

    <table>
        <thead>
            <tr><th>Producto</th><th class="num">Precio</th><th class="num">Stock</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td class="num">{{ $producto->precioFormateado() }}</td>
                    <td class="num">{{ $producto->stock }}</td>
                    <td>
                        <a href="{{ route('admin.productos.edit', $producto->id) }}">Editar</a>
                        {{-- Eliminar es un formulario (no un enlace): borrar nunca debe hacerse con GET.
                             @method simula DELETE porque los navegadores solo envían GET y POST. --}}
                        <form class="inline" method="post" action="{{ route('admin.productos.destroy', $producto->id) }}"
                              onsubmit="return confirm('¿Seguro?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-button">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
