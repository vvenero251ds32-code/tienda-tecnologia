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
    
    <article>
        <header>
            <strong>Reseñas de clientes</strong>
            @if ($producto->resenas->isNotEmpty())
                — <strong>{{ number_format($promedio, 1) }} / 5</strong> ({{ $producto->resenas->count() }} {{ $producto->resenas->count() === 1 ? 'reseña' : 'reseñas' }})
            @endif
        </header>

        @if ($puedeResenar)
            <form method="POST" action="{{ route('resenas.store', $producto) }}">
                @csrf
                <div class="grid">
                    <div>
                        <label style="margin-bottom: 0.35rem;">Calificación</label>
                        @php $valorActual = (int) old('calificacion', $miResena?->calificacion ?? 5); @endphp
                        <div class="star-rating">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" id="star{{ $i }}" name="calificacion" value="{{ $i }}" @checked($valorActual === $i) required>
                                <label for="star{{ $i }}" title="{{ $i }} {{ $i === 1 ? 'estrella' : 'estrellas' }}">★</label>
                            @endfor
                        </div>
                        @error('calificacion') <small>{{ $message }}</small> @enderror
                    </div>

                    <label>Comentario (opcional)
                        <input name="comentario"
                               value="{{ old('comentario', $miResena?->comentario) }}"
                               placeholder="Comparte tu experiencia con el producto...">
                        @error('comentario') <small>{{ $message }}</small> @enderror
                    </label>
                </div>
                <button type="submit">{{ $miResena ? 'Actualizar mi reseña' : 'Publicar reseña' }}</button>
            </form>
        @endif

        @forelse ($producto->resenas as $resena)
            <div style="border-top: 1px solid var(--pico-muted-border-color); padding-top: 0.75rem; margin-top: 0.75rem;">
                <div class="acciones" style="justify-content: space-between;">
                    <div>
                        <strong>{{ $resena->user->name }}</strong>
                        · <span class="estrellas-fijas" title="{{ $resena->calificacion }} de 5">{{ str_repeat('★', $resena->calificacion) }}{{ str_repeat('☆', 5 - $resena->calificacion) }}</span>
                        · <small>{{ $resena->created_at->format('d/m/Y') }}</small>
                    </div>
                    @if (auth()->check() && (auth()->user()->tieneRol('admin') || auth()->id() === $resena->user_id))
                        <form method="POST" action="{{ route('resenas.destroy', $resena) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="contrast outline" style="padding: 0.25rem 0.6rem; font-size: 0.85rem;">Eliminar</button>
                        </form>
                    @endif
                </div>
                @if ($resena->comentario)
                    <p style="margin-top: 0.35rem; margin-bottom: 0;">{{ $resena->comentario }}</p>
                @endif
            </div>
        @empty
            <p><small>Este producto aún no tiene reseñas.</small></p>
        @endforelse
    </article>
@endsection