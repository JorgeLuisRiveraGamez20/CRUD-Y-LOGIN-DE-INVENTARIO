@extends('layout.index')

@section('barra_navegacion')
    <header>
        <nav>
            <div class="contenedor-usuario">
                <p class="p-usuario">Bienvenido, {{ auth()->user()->nombre }}</p>
            </div>

            <div class="contenedor-opciones">
                <a class="a-productos" href="{{ route('index') }}">Inicio</a>
            </div>
        </nav>
    </header>
@endsection

@section('productos')
<div class="contenedor-general-productos">
    @forelse ($productos as $pro)
        <div class="contenedor-productos">
            <h3 class="titulo-productos">{{ $pro->nombre }}</h3>
            <p><span>Descripción:</span> {{ $pro->descripcion }}</p>
            <p><span>Stock:</span> {{ $pro->stock }}</p>
            <p><span>Precio:</span> ${{ $pro->precio }}</p>
            <div class="contenedor-acciones">
                <a href="{{ route('modificar_producto', $pro->id) }}" class="btn-editar">Modificar</a>
                <form class="form-eliminar" action="{{ route('eliminar_producto', $pro->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-eliminar">Eliminar</button>
                </form>
            </div>
        </div>
    @empty
        <div class="sin-productos">
            <p>Sin productos</p>
        </div>
    @endforelse
</div>
@endsection