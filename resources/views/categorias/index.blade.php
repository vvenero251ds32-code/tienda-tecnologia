@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
    <hgroup>
        <h1>Categorías de Productos</h1>
        <p>Gestión y estado del catálogo por categoría</p>
    </hgroup>

    <form method="GET" action="{{ route('categorias.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Buscar por nombre o descripción">

            <select name="estado">
                <option value="activas" @selected($estado === 'activas')>Activas</option>
                <option value="inactivas" @selected($estado === 'inactivas')>Inactivas</option>
                <option value="todas" @selected($estado === 'todas')>Todas</option>
            </select>

            <button type="submit">Filtrar</button>
        </div>
    </form>

    <p>
        <a href="{{ route('categorias.create') }}" role="button">+ Registrar categoría</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Productos</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td><strong>{{ $categoria->nombre }}</strong></td>
                    <td>{{ $categoria->descripcion ?? '—' }}</td>
                    <td>{{ $categoria->productos_count }} prod.</td>
                    <td><x-estado :activo="$categoria->activo" /></td>
                    <td>
                        <a href="{{ route('categorias.show', $categoria) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No se encontraron categorías.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $categorias->links() }}
@endsection