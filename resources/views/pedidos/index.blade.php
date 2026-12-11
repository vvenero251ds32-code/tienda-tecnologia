@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('contenido')
    <hgroup>
        <h1>{{ auth()->user()->tieneRol('admin') ? 'Gestión de pedidos' : 'Mis pedidos' }}</h1>
        <p>Historial y seguimiento de órdenes de compra</p>
    </hgroup>

    @if ($resumenDia)
        <div class="grid">
            <article>
                <small>Pedidos ({{ $dia->format('d/m/Y') }})</small><br>
                <strong>{{ $resumenDia['total'] }}</strong>
            </article>
            <article>
                <small>Pendientes de pago</small><br>
                <strong>{{ $resumenDia['pendientes'] }}</strong>
            </article>
            <article>
                <small>Listos para despachar</small><br>
                <strong>{{ $resumenDia['por_enviar'] }}</strong>
            </article>
            <article>
                <small>Enviados / Entregados</small><br>
                <strong>{{ $resumenDia['despachados'] }}</strong>
            </article>
            <article>
             <small>{{ auth()->user()->tieneRol('admin') ? 'Facturación del día' : 'Total comprado del día' }}</small><br>
             <strong>S/ {{ number_format($resumenDia['monto'], 2) }}</strong>
         </article>
        </div>
    @endif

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

        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.25rem;">
         <a href="{{ route('pedidos.index', ['fecha' => $anterior->toDateString()]) }}"
            role="button" class="secondary" style="padding: 0.45rem 0.9rem; font-size: 0.9rem;">
             ← Día anterior
         </a>
         <a href="{{ route('pedidos.index', ['fecha' => today()->toDateString()]) }}"
            role="button" class="{{ request('fecha') === today()->toDateString() ? '' : 'outline' }}"
            style="padding: 0.45rem 0.9rem; font-size: 0.9rem;">
             Pedidos de hoy
         </a>
         <a href="{{ route('pedidos.index', ['fecha' => $siguiente->toDateString()]) }}"
            role="button" class="secondary" style="padding: 0.45rem 0.9rem; font-size: 0.9rem;">
             Día siguiente →
         </a>
         <a href="{{ route('pedidos.index') }}"
            role="button" class="contrast outline" style="padding: 0.45rem 0.9rem; font-size: 0.9rem; margin-left: auto;">
             Ver todos (quitar filtros)
         </a>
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