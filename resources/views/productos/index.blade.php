@extends('layouts.app')

@section('titulo', 'Catálogo de Productos')

@section('contenido')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
        <hgroup style="margin-bottom: 0;">
            <h1>Catálogo de Productos</h1>
            <p>Explora nuestro inventario disponible con precios vigentes</p>
        </hgroup>

        @php
            /** @var \App\Models\User|null $usuario */
            $usuario = \Illuminate\Support\Facades\Auth::user();
        @endphp
        @if ($usuario?->tieneRol('admin'))
            <a href="{{ route('productos.create') }}" role="button">+ Registrar producto</a>
        @endif
    </div>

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

    @if ($productos->isEmpty())
        <article>
            <p style="margin: 0;">No se encontraron productos con los filtros aplicados.</p>
        </article>
    @else
        <div class="productos-grid">
            @foreach ($productos as $producto)
                <article class="producto-card">
                    <div>
                        <div class="producto-meta">
                            <span>{{ $producto->categoria->nombre }} · <strong>{{ $producto->marca->nombre }}</strong></span>
                            @if ($producto->precio_vigente < $producto->precio_regular)
                                <span class="badge-oferta">OFERTA</span>
                            @endif
                        </div>

                        <h3 class="producto-titulo">
                            <a href="{{ route('productos.show', $producto) }}">{{ $producto->nombre }}</a>
                        </h3>
                        <small style="color: #64748b;">
                            SKU: <code>{{ $producto->sku }}</code> · Modelo: {{ $producto->modelo ?? 'Estándar' }}
                        </small>
                    </div>

                    <div>
                        <div class="producto-precio-box">
                            @if ($producto->precio_vigente < $producto->precio_regular)
                                <div><span class="precio-tachado">S/ {{ number_format($producto->precio_regular, 2) }}</span></div>
                                <div class="precio-actual">S/ {{ number_format($producto->precio_vigente, 2) }}</div>
                            @else
                                <div class="precio-actual">S/ {{ number_format($producto->precio_regular, 2) }}</div>
                            @endif

                            <small class="{{ $producto->stock > 0 ? 'stock-disponible' : 'stock-agotado' }}">
                                {{ $producto->stock > 0 ? "Stock: {$producto->stock} unid." : 'Sin stock' }}
                            </small>
                            @if (! $producto->activo)
                                · <span class="estado-inactivo">Inactivo</span>
                            @endif
                        </div>

                        <div class="acciones">
                            <a href="{{ route('productos.show', $producto) }}" role="button" class="outline" style="flex: 1; text-align: center;">
                                Ver detalle
                            </a>

                            @if ((! $usuario || ! $usuario->tieneRol('admin')) && $producto->activo && $producto->stock > 0)
                                <form method="POST" action="{{ route('carrito.agregar', $producto) }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit">+ Carrito</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $productos->links() }}
    @endif
@endsection