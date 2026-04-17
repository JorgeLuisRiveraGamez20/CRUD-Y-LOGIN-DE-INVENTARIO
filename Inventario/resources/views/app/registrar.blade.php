@extends('layout.acceso')

@section('formulario')
    <form action="{{ route('registro') }}" method="POST">
        @csrf

        <h2>Registrar</h2>

        <input type="text" name="nombre" placeholder="Nombre" required value="{{ old('nombre') }}">
        @error('nombre')
            <p style="color: red">{{ $message }}</p>
        @enderror

        <input type="email" name="email" placeholder="Correo electrónico" required value="{{ old('email') }}">
        @error('email')
            <p style="color: red">{{ $message }}</p>
        @enderror

        <input type="password" name="password" placeholder="Contraseña" required required>
        @error('password')
            <p style="color: red">{{ $message }}</p>
        @enderror

        <button type="submit">Registrar</button>
        <p>¿Ya tienes una cuenta? <a href="{{ route('iniciar_sesion') }}">Inicia sesión</a></p>
    </form>
@endsection