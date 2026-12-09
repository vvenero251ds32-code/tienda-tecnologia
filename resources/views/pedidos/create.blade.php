@extends('layouts.app')

@section('titulo', 'Confirmar pedido')

@section('contenido')
    <hgroup>
        <h1>Confirmar pedido</h1>
        <p>Selecciona la dirección de entrega y verifica el resumen de tu compra</p>
    </hgroup>

    <form method="POST" action="{{ route('pedidos.store') }}">
        @csrf

        <article>
            <header><strong>1. Dirección de envío</strong></header>
            @foreach ($direcciones as $direccion)
                <label>
                    <input type="radio" name="direccion_id" value="{{ $direccion->id }}"
                           @checked(old('direccion_id', $direcciones->firstWhere('es_principal', true)?->id ?? $direcciones->first()->id) == $direccion->id)>
                    <strong>{{ $direccion->calle }}</strong> — {{ $direccion->ciudad }}
                    @if ($direccion->referencia)
                        <small>({{ $direccion->referencia }})</small>
                    @endif
                    @if ($direccion->es_principal)
                        <mark>Principal</mark>
                    @endif
                </label>
            @endforeach
            @error('direccion_id') <small>{{ $message }}</small> @enderror
            <p><small><a href="{{ route('direcciones.create') }}">+ Agregar otra dirección</a></small></p>
        </article>

        <article>
            <header><strong>2. Resumen de productos</strong></header>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cant.</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->producto->nombre }} <small>({{ $detalle->producto->marca->nombre }})</small></td>
                        <td>S/ {{ number_format($detalle->producto->precio_vigente, 2) }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>S/ {{ number_format($detalle->cantidad * $detalle->producto->precio_vigente, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right;">Subtotal:</td>
                        <td>S/ {{ number_format($subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: right;">IGV incluido (18%):</td>
                        <td>S/ {{ number_format($impuestos, 2) }}</td>
                    </tr>
                    <tr>
                        <th colspan="3" style="text-align: right;">Total a pagar:</th>
                        <th><strong>S/ {{ number_format($total, 2) }}</strong></th>
                    </tr>
                </tfoot>
            </table>
        </article>

        <div class="acciones">
            <button type="submit">Generar pedido</button>
            <a href="{{ route('carrito.index') }}" class="secondary" role="button">Volver al carrito</a>
        </div>
    </form>
@endsection