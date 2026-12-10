@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('contenido')
    <hgroup>
        <h1>{{ auth()->user()->tieneRol('admin') ? 'Gestión de pedidos' : 'Mis pedidos' }}</h1>
        <p>Historial y seguimiento de órdenes de compra</p>
    </hgroup>

    <form method="GET" action="{{ route('pedidos.index') }}" class="grid">
            <label>Fecha
                <input type="date" name="fecha" value="{{ request('fecha') }}">
            </label>
            <label>Estado
                <select name="estado">
                    <option value="">Todos los estados</option>
                    @foreach (\App\Models\Pedido::ESTADOS as $est)
                        <option value="{{ $est }}" @selected($estado === $est)>{{ ucfirst($est) }}</option>
                    @endforeach
                </select>
            </label>
            @if (auth()->user()->tieneRol('admin'))
                <label>Cliente
                    <input type="search" name="buscar" placeholder="Nombre o documento"
                           value="{{ request('buscar') }}">
                </label>
            @endif
            <div style="display: flex; align-items: end;">
                <button type="submit" style="width: 100%;">Filtrar</button>
            </div>
        </form>

        <div class="acciones">
            <a href="{{ route('pedidos.index', ['fecha' => today()->toDateString()]) }}">Pedidos de hoy</a>
            <a href="{{ route('pedidos.index') }}">Quitar filtros</a>
        </div>

    <article class="tabla-card">
            <table>
            <thead>
                <tr>
                    <th>Pedido</th>
                    @if (auth()->user()->tieneRol('admin'))
                        <th>Cliente</th>
                    @endif
                    <th>Fecha</th>
                    <th>Ítems</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pedidos as $pedido)
                <tr>
                    <td><strong>#{{ $pedido->id }}</strong></td>
                    @if (auth()->user()->tieneRol('admin'))
                        <td>{{ $pedido->user->name }}</td>
                    @endif
                    <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $pedido->detalles_count }} prod.</td>
                    <td><strong>S/ {{ number_format($pedido->total, 2) }}</strong></td>
                    <td><span class="badge-estado badge-{{ $pedido->estado }}">{{ ucfirst($pedido->estado) }}</span></td>
                    <td><a href="{{ route('pedidos.show', $pedido) }}">Ver detalle</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->tieneRol('admin') ? 7 : 6 }}">No se encontraron pedidos.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </article>
    

    {{ $pedidos->links() }}
@endsection