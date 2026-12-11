@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <article style="max-width: 440px; margin: 2.5rem auto; padding: 2rem;">
    <header style="margin: -2rem -2rem 1.5rem -2rem; padding: 1.25rem 2rem;">
        <h2 style="margin: 0; font-size: 1.35rem;">⚡ Iniciar sesión</h2>
        <small style="color: #64748b;">Accede a tu cuenta de {{ config('app.name') }}</small>
    </header>
        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <label>Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}"
                       autocomplete="username" autofocus
                       @error('email') aria-invalid="true" @enderror>
                @error('email') <small>{{ $message }}</small> @enderror
            </label>

            <label>Contraseña
                <input type="password" name="password"
                       autocomplete="current-password"
                       @error('password') aria-invalid="true" @enderror>
                @error('password') <small>{{ $message }}</small> @enderror
            </label>

            <label>
                <input type="checkbox" name="recordar" value="1">
                Mantener la sesión iniciada
            </label>

            <button type="submit">Ingresar</button>
        </form>
        
        <footer style="margin: 1.5rem -2rem -2rem -2rem; padding: 1rem 2rem; text-align: center;">
            <small>¿Aún no tienes cuenta? <a href="{{ route('registro.create') }}">Regístrate gratis</a></small>
        </footer>
    </article>
@endsection