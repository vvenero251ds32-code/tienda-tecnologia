@extends('layouts.app')

@section('titulo', "Pedido #{$pedido->id}")

@section('contenido')
    <hgroup>
        <h1>Pedido #{{ $pedido->id }} — <span class="badge-estado badge-{{ $pedido->estado }}">{{ ucfirst($pedido->estado) }}</span></h1>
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

    <article class="tabla-card">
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
    </article>

    <article>
        <header><strong>Pagos registrados</strong></header>

        @if ($pedido->pagos->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Método</th>
                        <th>Monto</th>
                        <th>Referencia</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        @if (auth()->user()->tieneRol('admin'))
                            <th>Acción</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                @foreach ($pedido->pagos as $pago)
                    <tr>
                        <td>{{ $pago->metodo === 'pasarela_simulada' ? 'Pasarela simulada' : 'Transferencia bancaria' }}</td>
                        <td>S/ {{ number_format($pago->monto, 2) }}</td>
                        <td>{{ $pago->referencia ?? '—' }}</td>
                        <td><mark>{{ ucfirst($pago->estado) }}</mark></td>
                        <td>{{ ($pago->pagado_en ?? $pago->created_at)->format('d/m/Y H:i') }}</td>
                        @if (auth()->user()->tieneRol('admin'))
                            <td class="acciones">
                                @if ($pago->estado === 'pendiente')
                                    <form method="POST" action="{{ route('pagos.validar', $pago) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="accion" value="confirmar">
                                        <button type="submit">Confirmar</button>
                                    </form>
                                    <form method="POST" action="{{ route('pagos.validar', $pago) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="accion" value="rechazar">
                                        <button type="submit" class="contrast outline">Rechazar</button>
                                    </form>
                                @else
                                    <small>{{ $pago->validador ? 'Por ' . $pago->validador->name : 'Automático' }}</small>
                                @endif
                            </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p><small>Aún no se ha registrado ningún pago para este pedido.</small></p>
        @endif

        @php
            $tienePagoActivo = $pedido->pagos->whereIn('estado', ['pendiente', 'confirmado'])->isNotEmpty();
        @endphp

        @if (auth()->user()->id === $pedido->user_id && $pedido->estado === 'pendiente' && ! $tienePagoActivo)
            <form method="POST" action="{{ route('pagos.store', $pedido) }}">
                @csrf
                <div class="grid">
                    <label>Método de pago
                        <select name="metodo">
                            <option value="pasarela_simulada" @selected(old('metodo') === 'pasarela_simulada')>
                                Pasarela simulada (confirmación inmediata)
                            </option>
                            <option value="transferencia" @selected(old('metodo') === 'transferencia')>
                                Transferencia bancaria (requiere validación)
                            </option>
                        </select>
                        @error('metodo') <small>{{ $message }}</small> @enderror
                    </label>

                    <label>N.° de operación / referencia (obligatorio si es transferencia)
                        <input name="referencia" value="{{ old('referencia') }}"
                               placeholder="Ej. OP-98451236"
                               @error('referencia') aria-invalid="true" @enderror>
                        @error('referencia') <small>{{ $message }}</small> @enderror
                    </label>
                </div>
                <button type="submit">Registrar pago (S/ {{ number_format($pedido->total, 2) }})</button>
            </form>
        @endif
    </article>

    @if ($pedido->esEditable())
            @can('cambiarEstado', $pedido)
                <article>
                    <header><strong>Actualizar estado del pedido (Administrador)</strong></header>

                    @if (in_array('enviado', $pedido->transicionesPermitidas(), true))
                        <form method="POST" action="{{ route('pedidos.estado', $pedido) }}" class="grid">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="enviado">
                            <input name="empresa_envio" placeholder="Empresa (Ej. Olva Courier, Shalom)" required>
                            <input name="codigo_seguimiento" placeholder="Código de seguimiento" required>
                            <button type="submit">{{ \App\Models\Pedido::ACCIONES['enviado'] }}</button>
                        </form>
                    @endif

                    @if (in_array('entregado', $pedido->transicionesPermitidas(), true))
                        <form method="POST" action="{{ route('pedidos.estado', $pedido) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="entregado">
                            <button type="submit">{{ \App\Models\Pedido::ACCIONES['entregado'] }}</button>
                        </form>
                    @endif

                    @if (in_array('cancelado', $pedido->transicionesPermitidas(), true))
                        <form method="POST" action="{{ route('pedidos.estado', $pedido) }}"
                              onsubmit="return confirm('¿Cancelar este pedido y devolver el stock al catálogo?')"
                              style="margin-top: 0.75rem;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="cancelado">
                            <button type="submit" class="contrast outline">{{ \App\Models\Pedido::ACCIONES['cancelado'] }}</button>
                        </form>
                    @endif
                </article>
            @endcan
        @endif

    <p><a href="{{ route('pedidos.index') }}">← Volver a pedidos</a></p>
@endsection