@extends('layout.acceso')

@section('formulario')
    <form action="/inicio_sesion" method="POST">
        @csrf

        <h2>Iniciar sesión</h2>

        <input type="email" name="email" placeholder="Correo electrónico" required>

        <input type="password" name="password" placeholder="Contraseña" required required>

        @if (session('mensaje_error'))
            <p style="color: rgb(61, 53, 53)">{{ session('mensaje_error') }}</p>
        @endif

        <button type="submit">Iniciar sesión</button>
        <p>¿Aun no tienes una cuenta? <a href="{{ route('registrar') }}">Registrar</a></p>
    </form>
@endsection