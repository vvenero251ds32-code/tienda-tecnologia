<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">

    <style>
        .aviso-ok    { border-left: 6px solid #2f7d52; }
        .aviso-error { border-left: 6px solid #b3261e; }
        .acciones    { display: flex; gap: 1rem; align-items: center; }
        .precio-tachado { text-decoration: line-through; opacity: 0.6; font-size: 0.9em; }

        .estado-activo   { background: #e6f2ea; color: #2f7d52; }
        .estado-inactivo { background: #f6e3e3; color: #b3261e; }

        nav form   { margin: 0; }
        nav button { margin: 0; padding: .35rem .9rem; }
    </style>
</head>
<body>
    <header class="container">
        <nav>
            <ul><li><strong>{{ config('app.name') }}</strong></li></ul>

            <ul>
                <li><a href="{{ route('inicio') }}">Inicio</a></li>
                <li><a href="{{ route('productos.index') }}">Catálogo</a></li>

                @auth
                        @if (auth()->user()->tieneRol('admin'))
                            <li><a href="{{ route('categorias.index') }}">Categorías</a></li>
                            <li><a href="{{ route('marcas.index') }}">Marcas</a></li>
                            <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                            <li><a href="{{ route('pedidos.index') }}">Pedidos</a></li>
                        @else
                            @php
                                $itemsCarrito = auth()->user()->carrito?->detalles()->sum('cantidad') ?? 0;
                            @endphp
                            <li>
                                <a href="{{ route('carrito.index') }}">
                                    Carrito{{ $itemsCarrito > 0 ? " ({$itemsCarrito})" : '' }}
                                </a>
                            </li>
                            <li><a href="{{ route('pedidos.index') }}">Pedidos</a></li>
                            <li><a href="{{ route('direcciones.index') }}">Direcciones</a></li>
                        @endif
                    @endauth
            </ul>

            <ul>
                @auth
                    <li><small>{{ auth()->user()->name }}
                        · {{ auth()->user()->nombreRol() }}</small></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" role="button" class="outline">Iniciar sesión</a></li>
                @endauth
            </ul>
        </nav>
    </header>
    <main class="container">
        @if (session('ok'))
            <article class="aviso-ok">{{ session('ok') }}</article>
        @endif
        @if (session('error'))
            <article class="aviso-error">{{ session('error') }}</article>
        @endif

        @yield('contenido')
    </main>
    <footer class="container">
        <small>DSI406 · Tecnología Backend · IES Túpac Amaru</small>
    </footer>
</body>
</html>