@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <h1>Editar: {{ $producto->nombre }}</h1>

    <form class="form-card" method="post" action="{{ route('admin.productos.update', $producto->id) }}">
        @csrf
        @method('PUT')
        {{-- old(campo, valor actual): lo escrito tras un error, o si no el valor guardado --}}
        @include('admin.productos._campos', ['producto' => $producto])
        <button type="submit">Actualizar</button>
    </form>
@endsection
