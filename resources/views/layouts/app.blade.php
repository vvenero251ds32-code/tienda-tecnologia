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

            @auth
                <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('productos.index') }}">Catálogo</a></li>
                    @if (auth()->user()->tieneRol('admin'))
                        <li><a href="{{ route('categorias.index') }}">Categorías</a></li>
                        <li><a href="#">Marcas</a></li>
                        <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                    @endif
                    <li><a href="#">Carrito</a></li>
                    <li><a href="#">Pedidos</a></li>
                <ul>
                    <li><small>{{ auth()->user()->name }}
                        · {{ auth()->user()->nombreRol() }}</small></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                </ul>
            @endauth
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