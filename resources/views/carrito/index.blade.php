@extends('layouts.app')

@section('titulo', 'Mi carrito')

@section('contenido')
    <hgroup>
        <h1>Mi carrito de compras</h1>
        <p>Revisa tus productos antes de confirmar el pedido</p>
    </hgroup>

    @if ($detalles->isEmpty())
        <article>
            <p>Tu carrito está vacío.</p>
            <a href="{{ route('productos.index') }}" role="button">Explorar catálogo</a>
        </article>
    @else
    <article class="tabla-card">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio unit.</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @foreach ($detalles as $detalle)
                @php
                    $producto = $detalle->producto;
                    $subtotal = $detalle->cantidad * $producto->precio_vigente;
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('productos.show', $producto) }}">
                            <strong>{{ $producto->nombre }}</strong>
                        </a>
                        <br>
                        <small>{{ $producto->marca->nombre }} · Stock: {{ $producto->stock }} unid.</small>
                    </td>
                    <td>S/ {{ number_format($producto->precio_vigente, 2) }}</td>
                    <td>
                        <form method="POST" action="{{ route('carrito.actualizar', $detalle) }}" class="acciones" style="flex-wrap: nowrap;">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="cantidad"
                                   value="{{ $detalle->cantidad }}"
                                   min="1" max="{{ max(1, $producto->stock) }}"
                                   style="width: 5rem; margin-bottom: 0;">
                            <button type="submit" class="secondary outline">Actualizar</button>
                        </form>
                    </td>
                    <td><strong>S/ {{ number_format($subtotal, 2) }}</strong></td>
                    <td>
                        <form method="POST" action="{{ route('carrito.eliminar', $detalle) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="contrast outline">Quitar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total a pagar</th>
                    <th colspan="2"><strong>S/ {{ number_format($total, 2) }}</strong></th>
                </tr>
            </tfoot>
        </table>
    </article>
        
        <div class="acciones">
            <a href="{{ route('productos.index') }}" class="secondary" role="button">Seguir comprando</a>

            <form method="POST" action="{{ route('carrito.vaciar') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary outline">Vaciar carrito</button>
            </form>

            <a href="{{ route('pedidos.create') }}" role="button">Confirmar pedido</a>
        </div>
    @endif
@endsection