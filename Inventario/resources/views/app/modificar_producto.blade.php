@extends('layout.index')

@section('formulario')
<div class="contenedor-formulario-editar">
    <form class="form-editar" action="{{ route('producto_modificado', $producto->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h2>Modificar Producto</h2>

        <input type="text" name="nombre" placeholder="Nombre" required value="{{ old('nombre', $producto->nombre) }}">
        @session('nombre')
            <p style="color: red">{{ $message }}</p>
        @endsession

        <input type="text" name="descripcion" placeholder="Descripción" required value="{{ old('descripcion', $producto->descripcion) }}">
        @session('descripcion')
            <p style="color: red">{{ $message }}</p>
        @endsession

        <input type="number" name="precio" placeholder="Precio" required value="{{ old('precio', $producto->precio) }}">
        @session('precio')
            <p style="color: red">{{ $message }}</p>
        @endsession

        <input type="number" name="stock" placeholder="Stock" required value="{{ old('stock', $producto->stock) }}">
        @session('stock')
            <p style="color: red">{{ $message }}</p>
        @endsession

        <button type="submit" class="btn-guardar">Guardar</button>
        <button class="btn-cancelar"><a href="{{ route('leer_productos') }}" class="a-cancelar">Cancelar</a></button>
    </form>
</div>
@endsection