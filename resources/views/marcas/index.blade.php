@extends('layouts.app')

@section('titulo', 'Marcas')

@section('contenido')
    <hgroup>
        <h1>Marcas</h1>
        <p>Fabricantes disponibles en el catálogo de la tienda</p>
    </hgroup>

    <p><a href="{{ route('marcas.create') }}" role="button">+ Nueva marca</a></p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Productos</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($marcas as $marca)
            <tr>
                <td><a href="{{ route('marcas.show', $marca) }}">{{ $marca->nombre }}</a></td>
                <td>{{ $marca->productos_count }}</td>
                <td><x-estado :activo="$marca->activo" /></td>
                <td class="acciones">
                    <a href="{{ route('marcas.edit', $marca) }}">Editar</a>
                    <form method="POST" action="{{ route('marcas.estado', $marca) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="secondary outline">
                            {{ $marca->activo ? 'Desactivar' : 'Activar' }}
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No hay marcas registradas.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $marcas->links() }}
@endsection