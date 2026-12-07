@extends('layouts.app')

@section('titulo', $producto->nombre)

@section('contenido')
    <hgroup>
        <h1>{{ $producto->nombre }}</h1>
        <p>
            SKU: <code>{{ $producto->sku }}</code> ·
            {{ $producto->categoria->nombre }} · {{ $producto->marca->nombre }}
        </p>
    </hgroup>

    <article>
        <p><strong>Modelo:</strong> {{ $producto->modelo ?? 'No especificado' }}</p>
        <p><strong>Descripción:</strong> {{ $producto->descripcion ?? 'Sin descripción.' }}</p>
        <p>
            <strong>Precio vigente:</strong>
            @if ($producto->precio_vigente < $producto->precio_regular)
                <span class="precio-tachado">S/ {{ number_format($producto->precio_regular, 2) }}</span>
                <strong>S/ {{ number_format($producto->precio_vigente, 2) }}</strong>
                <small>(Oferta válida hasta {{ $producto->fin_oferta?->format('d/m/Y') }})</small>
            @else
                <strong>S/ {{ number_format($producto->precio_regular, 2) }}</strong>
            @endif
        </p>
        <p><strong>Stock disponible:</strong> {{ $producto->stock }} unidades</p>
        <p><strong>Garantía oficial:</strong> {{ $producto->meses_garantia }} meses</p>
        <p><strong>Estado:</strong> {{ $producto->activo ? 'Activo' : 'Inactivo' }}</p>
    </article>

    <h2>Últimas reseñas de clientes</h2>
    @forelse ($resenas as $resena)
        <article>
            <strong>{{ $resena->user->name }}</strong> · Calificación: {{ $resena->calificacion }}/5
            <p>{{ $resena->comentario }}</p>
        </article>
    @empty
        <p>Este producto aún no tiene reseñas registradas.</p>
    @endforelse

    <div class="acciones">
        @if (auth()->user()?->tieneRol('admin'))
            <a href="{{ route('productos.edit', $producto) }}" role="button">Editar</a>
        @endif

        @if (auth()->user()?->tieneRol('admin'))
            <form method="POST" action="{{ route('productos.destroy', $producto) }}"
                  onsubmit="return confirm('¿Eliminar este producto?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary">Eliminar</button>
            </form>
        @endif

        @if (!auth()->check() || !auth()->user()->tieneRol('admin'))
            @if ($producto->activo && $producto->stock > 0)
                <form method="POST" action="{{ route('carrito.agregar', $producto) }}" class="acciones">
                    @csrf
                    <input type="number" name="cantidad" value="1" min="1" max="{{ $producto->stock }}"
                           style="width: 5.5rem; margin-bottom: 0;">
                    <button type="submit">Agregar al carrito</button>
                </form>
            @endif
        @endif

        <a href="{{ route('productos.index') }}">Volver al catálogo</a>

    </div>
@endsection