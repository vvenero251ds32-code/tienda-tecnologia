<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container">
            <nav>
                <ul>
                    <li>
                        <a href="{{ route('inicio') }}" class="brand-logo">
                            <strong>⚡ {{ config('app.name') }}</strong>
                        </a>
                    </li>
                </ul>

                <ul>
                    <li>
                        <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'activo' : '' }}">Inicio</a>
                    </li>
                    <li>
                        <a href="{{ route('productos.index') }}" class="{{ request()->routeIs('productos.*') ? 'activo' : '' }}">Catálogo</a>
                    </li>

                    @auth
                        @if (auth()->user()->tieneRol('admin'))
                            <li><a href="{{ route('categorias.index') }}" class="{{ request()->routeIs('categorias.*') ? 'activo' : '' }}">Categorías</a></li>
                            <li><a href="{{ route('marcas.index') }}" class="{{ request()->routeIs('marcas.*') ? 'activo' : '' }}">Marcas</a></li>
                            <li><a href="{{ route('usuarios.index') }}" class="{{ request()->routeIs('usuarios.*') ? 'activo' : '' }}">Usuarios</a></li>
                            <li><a href="{{ route('pedidos.index') }}" class="{{ request()->routeIs('pedidos.*') ? 'activo' : '' }}">Pedidos</a></li>
                        @else
                            @php
                                $itemsCarrito = auth()->user()->carrito?->detalles()->sum('cantidad') ?? 0;
                            @endphp
                            <li>
                                <a href="{{ route('carrito.index') }}" class="{{ request()->routeIs('carrito.*') ? 'activo' : '' }}">
                                    Carrito
                                    @if ($itemsCarrito > 0)
                                        <span class="badge-carrito">{{ $itemsCarrito }}</span>
                                    @endif
                                </a>
                            </li>
                            <li><a href="{{ route('pedidos.index') }}" class="{{ request()->routeIs('pedidos.*') ? 'activo' : '' }}">Pedidos</a></li>
                            <li><a href="{{ route('direcciones.index') }}" class="{{ request()->routeIs('direcciones.*') ? 'activo' : '' }}">Direcciones</a></li>
                        @endif
                    @endauth
                </ul>

                <ul>
                    @auth
                        <li><span class="user-pill">{{ auth()->user()->name }} · {{ auth()->user()->nombreRol() }}</span></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="outline">Salir</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('registro.create') }}" role="button">Registrarse</a></li>
                        <li><a href="{{ route('login') }}" role="button" class="outline">Iniciar sesión</a></li>
                    @endauth
                </ul>
            </nav>
        </div>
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

    <footer class="pie-tienda">
        <div class="container" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
            <span><strong>{{ config('app.name') }}</strong> — Equipamiento y accesorios tecnológicos</span>
            <span>DSI406 · Tecnología Backend · IES Túpac Amaru</span>
        </div>
    </footer>
</body>
</html>