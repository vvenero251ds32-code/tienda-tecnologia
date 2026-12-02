@extends('layouts.app')

@section('titulo', $categoria->nombre)

@section('contenido')
    <hgroup>
        <h1>{{ $categoria->nombre }}</h1>
        <p>Estado en catálogo: <x-estado :activo="$categoria->activo" /></p>
    </hgroup>

    <article>
        <p><strong>Total de productos asociados:</strong> {{ $categoria->productos_count }}</p>
        <p><strong>Fecha de registro:</strong> {{ $categoria->created_at?->format('d/m/Y H:i') ?? '—' }}</p>
    </article>

    <h2>Productos en esta categoría</h2>
    @forelse ($productos as $prod)
        <p>
            <code>{{ $prod->sku }}</code> ·
            <a href="{{ route('productos.show', $prod) }}">{{ $prod->nombre }}</a>
            ({{ $prod->marca->nombre }}) — S/ {{ number_format($prod->precio_oferta ?? $prod->precio_regular, 2) }}
        </p>
    @empty
        <p>Esta categoría aún no tiene productos registrados.</p>
    @endforelse

    <div class="acciones">
        <a href="{{ route('categorias.edit', $categoria) }}" role="button">Editar</a>

        <form method="POST" action="{{ route('categorias.estado', $categoria) }}"
              onsubmit="return confirm('¿Cambiar el estado de esta categoría?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $categoria->activo ? 'Desactivar' : 'Activar' }}
            </button>
        </form>

        <a href="{{ route('categorias.index') }}">Volver al listado</a>
    </div>
@endsection