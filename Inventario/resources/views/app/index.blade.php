@extends('layout.index')

@section('barra_navegacion')
    <header>
        <nav>
            <div class="contenedor-usuario">
                <p class="p-usuario">Bienvenido, Jorge Luis</p>
            </div>

            <div class="contenedor-opciones">
                <a class="a-productos" href="{{ route('leer_productos') }}">Productos</a>
            </div>
        </nav>
    </header>
@endsection

@section('formulario')
    <div class="contenedor-index">
        <form action="{{ route('agregar_producto') }}" method="POST">
            @csrf

            <h2>Agregar Producto</h2>

            <input type="text" name="nombre" placeholder="Nombre">
            @error('nombre')
                <p style="color: red">{{ $message }}</p>
            @enderror

            <input type="text" name="descripcion" placeholder="Descripción">
            @error('descripcion')
                <p style="color: red">{{ $message }}</p>
            @enderror

            <input type="number" name="precio" placeholder="Precio">
            @error('precio')
                <p style="color: red">{{ $message }}</p>
            @enderror

            <input type="number" name="stock" placeholder="Stock">
            @error('stock')
                <p style="color: red; font-family: sans-serif">{{ $message }}</p>
            @enderror

            <button type="submit">Agregar</button>
            @if (session('mensaje_exito'))
                <p style="color: blue"; font-family: sans-serif>{{ session('mensaje_exito') }}</p>
            @endif
        </form>
    </div>
@endsection