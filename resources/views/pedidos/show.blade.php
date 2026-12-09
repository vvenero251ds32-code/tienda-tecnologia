@extends('layouts.app')

@section('titulo', "Pedido #{$pedido->id}")

@section('contenido')
    <hgroup>
        <h1>Pedido #{{ $pedido->id }} — <mark>{{ ucfirst($pedido->estado) }}</mark></h1>
        <p>Registrado el {{ $pedido->created_at->format('d/m/Y H:i') }} · Cliente: {{ $pedido->user->name }}</p>
    </hgroup>

    <div class="grid">
        <article>
            <header><strong>Dirección de entrega</strong></header>
            <p>
                {{ $pedido->direccion->calle }}<br>
                {{ $pedido->direccion->ciudad }}
                @if ($pedido->direccion->codigo_postal)
                    · CP {{ $pedido->direccion->codigo_postal }}
                @endif
                @if ($pedido->direccion->referencia)
                    <br><small>Ref.: {{ $pedido->direccion->referencia }}</small>
                @endif
            </p>
        </article>

        <article>
            <header><strong>Comprobante y seguimiento</strong></header>
            <p>
                <strong>Comprobante:</strong> {{ $pedido->numero_comprobante ?? 'Pendiente de pago' }}<br>
                @if ($pedido->empresa_envio)
                    <strong>Envío:</strong> {{ $pedido->empresa_envio }} ({{ $pedido->codigo_seguimiento }})
                @else
                    <small>Aún sin datos de despacho.</small>
                @endif
            </p>
        </article>
    </div>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th>Garantía</th>
                <th>Precio unit.</th>
                <th>Cant.</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($pedido->detalles as $detalle)
            <tr>
                <td><code>{{ $detalle->sku_producto }}</code></td>
                <td>{{ $detalle->nombre_producto }}</td>
                <td>{{ $detalle->meses_garantia_aplicados }} meses</td>
                <td>S/ {{ number_format($detalle->precio_unitario_aplicado, 2) }}</td>
                <td>{{ $detalle->cantidad }}</td>
                <td><strong>S/ {{ number_format($detalle->subtotal_linea, 2) }}</strong></td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align: right;">Subtotal:</td>
                <td>S/ {{ number_format($pedido->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td colspan="5" style="text-align: right;">IGV ({{ number_format($pedido->tasa_impuesto, 0) }}%):</td>
                <td>S/ {{ number_format($pedido->impuestos, 2) }}</td>
            </tr>
            <tr>
                <th colspan="5" style="text-align: right;">Total pagado / a pagar:</th>
                <th><strong>S/ {{ number_format($pedido->total, 2) }}</strong></th>
            </tr>
        </tfoot>
    </table>

    @if (auth()->user()->tieneRol('admin') && !in_array($pedido->estado, ['entregado', 'cancelado']))
        <article>
            <header><strong>Actualizar estado del pedido (Administrador)</strong></header>

            @if ($pedido->estado === 'pagado')
                <form method="POST" action="{{ route('pedidos.estado', $pedido) }}" class="grid">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="enviado">
                    <input name="empresa_envio" placeholder="Empresa (Ej. Olva Courier, Shalom)" required>
                    <input name="codigo_seguimiento" placeholder="Código de seguimiento" required>
                    <button type="submit">Marcar como enviado</button>
                </form>
            @endif

            @if ($pedido->estado === 'enviado')
                <form method="POST" action="{{ route('pedidos.estado', $pedido) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="entregado">
                    <button type="submit">Marcar como entregado</button>
                </form>
            @endif

            <form method="POST" action="{{ route('pedidos.estado', $pedido) }}"
                  onsubmit="return confirm('¿Cancelar este pedido y devolver el stock al catálogo?')"
                  style="margin-top: 0.75rem;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="estado" value="cancelado">
                <button type="submit" class="contrast outline">Cancelar pedido</button>
            </form>
        </article>
    @endif

    <p><a href="{{ route('pedidos.index') }}">← Volver a pedidos</a></p>
@endsection