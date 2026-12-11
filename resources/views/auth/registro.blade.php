@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <article style="max-width: 520px; margin: 2rem auto; padding: 2rem;">
        <header style="margin: -2rem -2rem 1.5rem -2rem; padding: 1.25rem 2rem;">
            <h2 style="margin: 0; font-size: 1.35rem;">⚡ Crear cuenta de cliente</h2>
            <small style="color: #64748b;">Regístrate en {{ config('app.name') }} para comprar y hacer seguimiento a tus pedidos</small>
        </header>

        <form method="POST" action="{{ route('registro.store') }}" novalidate>
            @csrf

            <label>Nombre completo
                <input type="text" name="name" value="{{ old('name') }}"
                       autocomplete="name" autofocus
                       @error('name') aria-invalid="true" @enderror>
                @error('name') <small>{{ $message }}</small> @enderror
            </label>

            <div class="grid">
                <label>DNI / Documento de identidad
                    <input type="text" name="documento_identidad" value="{{ old('documento_identidad') }}"
                           placeholder="Ej. 71234567"
                           @error('documento_identidad') aria-invalid="true" @enderror>
                    @error('documento_identidad') <small>{{ $message }}</small> @enderror
                </label>

                <label>Teléfono / Celular (opcional)
                    <input type="text" name="telefono" value="{{ old('telefono') }}"
                           placeholder="Ej. 984123456" autocomplete="tel"
                           @error('telefono') aria-invalid="true" @enderror>
                    @error('telefono') <small>{{ $message }}</small> @enderror
                </label>
            </div>

            <label>Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}"
                       autocomplete="email"
                       @error('email') aria-invalid="true" @enderror>
                @error('email') <small>{{ $message }}</small> @enderror
            </label>

            <label>Contraseña
                <input type="password" name="password"
                       placeholder="Mínimo 8 caracteres"
                       autocomplete="new-password"
                       @error('password') aria-invalid="true" @enderror>
                @error('password') <small>{{ $message }}</small> @enderror
            </label>

            <label>Confirmar contraseña
                <input type="password" name="password_confirmation"
                       placeholder="Repite tu contraseña"
                       autocomplete="new-password">
            </label>

            <button type="submit" style="width: 100%; margin-top: 0.5rem;">Crear mi cuenta</button>
        </form>

        <footer style="margin: 1.5rem -2rem -2rem -2rem; padding: 1rem 2rem; text-align: center;">
            <small>¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a></small>
        </footer>
    </article>
@endsection