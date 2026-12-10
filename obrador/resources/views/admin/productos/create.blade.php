@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <h1>Nuevo producto</h1>

    <form class="form-card" method="post" action="{{ route('admin.productos.store') }}">
        @csrf
        @include('admin.productos._campos', ['producto' => null])
        <button type="submit">Guardar</button>
    </form>
@endsection
