@extends('layouts.app')

@section('titulo', 'Catálogo de Productos')

@section('contenido')
    <hgroup>
        <h1>Catálogo de Productos</h1>
        <p>Mostrando catálogo de productos</p>
    </hgroup>

    <form method="GET" action="{{ route('productos.index') }}" class="grid">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="Buscar por SKU, nombre o modelo">

        <select name="categoria_id">
            <option value="">Todas las categorías</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected($categoriaId == $categoria->id)>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filtrar</button>
    </form>

    @if (auth()->user()?->tieneRol('admin'))
        <p><a href="{{ route('productos.create') }}" role="button">+ Registrar producto</a></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto / Modelo</th>
                <th>Categoría / Marca</th>
                <th>Precio (S/)</th>
                <th>Stock</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
                <tr>
                    <td><code>{{ $producto->sku }}</code></td>
                    <td>
                        <a href="{{ route('productos.show', $producto) }}"><strong>{{ $producto->nombre }}</strong></a><br>
                        <small>{{ $producto->modelo ?? 'Sin modelo' }}</small>
                    </td>
                    <td>{{ $producto->categoria->nombre }} · {{ $producto->marca->nombre }}</td>
                    <td>
                        @if ($producto->precio_vigente < $producto->precio_regular)
                            <span class="precio-tachado">S/ {{ number_format($producto->precio_regular, 2) }}</span><br>
                            <strong>S/ {{ number_format($producto->precio_vigente, 2) }}</strong>
                        @else
                            <strong>S/ {{ number_format($producto->precio_regular, 2) }}</strong>
                        @endif
                    </td>
                    <td>{{ $producto->stock }} unid.</td>
                    <td>
                        @if ((!auth()->check() || !auth()->user()->tieneRol('admin')) && $producto->activo && $producto->stock > 0)
                            <form method="POST" action="{{ route('carrito.agregar', $producto) }}">
                                @csrf
                                <button type="submit" class="outline">+ Carrito</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No se encontraron productos.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $productos->links() }}
@endsection