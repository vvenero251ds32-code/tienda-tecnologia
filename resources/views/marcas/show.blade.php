@extends('layouts.app')

@section('titulo', $marca->nombre)

@section('contenido')
    <hgroup>
        <h1>{{ $marca->nombre }}</h1>
        <p><x-estado :activo="$marca->activo" /> · {{ $marca->productos_count }} producto(s) asociado(s)</p>
    </hgroup>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio (S/)</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($productos as $producto)
            <tr>
                <td><code>{{ $producto->sku }}</code></td>
                <td><a href="{{ route('productos.show', $producto) }}">{{ $producto->nombre }}</a></td>
                <td>{{ $producto->categoria->nombre }}</td>
                <td>S/ {{ number_format($producto->precio_vigente, 2) }}</td>
                <td>{{ $producto->stock }} unid.</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Esta marca aún no tiene productos asociados.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $productos->links() }}

    <div class="acciones">
        <a href="{{ route('marcas.edit', $marca) }}" role="button">Editar</a>
        <a href="{{ route('marcas.index') }}">Volver a marcas</a>
    </div>
@endsection