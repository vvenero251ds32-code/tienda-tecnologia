<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagoController extends Controller
{
    public function store(Request $request, Pedido $pedido)
    {
        $user = $request->user();
        abort_unless($pedido->user_id === $user->id, 403);

        if ($pedido->estado !== 'pendiente') {
            return back()->with('error', 'Este pedido no admite nuevos registros de pago.');
        }

        if ($pedido->pagos()->whereIn('estado', ['pendiente', 'confirmado'])->exists()) {
            return back()->with('error', 'Ya existe un pago registrado o en verificación para este pedido.');
        }

        $datos = $request->validate([
            'metodo'     => ['required', 'in:pasarela_simulada,transferencia'],
            'referencia' => ['required_if:metodo,transferencia', 'nullable', 'string', 'max:100'],
        ], [
            'metodo.required'        => 'Selecciona un método de pago.',
            'referencia.required_if' => 'Ingresa el número de operación o referencia de la transferencia.',
        ]);

        $metodo = $datos['metodo'];

        DB::transaction(function () use ($pedido, $metodo, $datos) {
            if ($metodo === 'pasarela_simulada') {
                $ahora = now();
                $comprobante = 'B001-' . str_pad((string) $pedido->id, 8, '0', STR_PAD_LEFT);

                Pago::create([
                    'pedido_id'  => $pedido->id,
                    'metodo'     => 'pasarela_simulada',
                    'monto'      => $pedido->total,
                    'estado'     => 'confirmado',
                    'referencia' => 'PAS-' . strtoupper(substr(md5((string) $pedido->id . $ahora), 0, 10)),
                    'pagado_en'  => $ahora,
                ]);

                $pedido->update([
                    'estado'             => 'pagado',
                    'numero_comprobante' => $comprobante,
                    'pagado_en'          => $ahora,
                ]);
            } else {
                Pago::create([
                    'pedido_id'  => $pedido->id,
                    'metodo'     => 'transferencia',
                    'monto'      => $pedido->total,
                    'estado'     => 'pendiente',
                    'referencia' => trim($datos['referencia']),
                ]);
            }
        });

        $mensaje = $metodo === 'pasarela_simulada'
            ? 'Pago procesado con éxito y comprobante emitido.'
            : 'Transferencia registrada. Queda pendiente de validación por el administrador.';

        return redirect()->route('pedidos.show', $pedido)->with('ok', $mensaje);
    }

    public function validar(Request $request, Pago $pago)
    {
        $admin = $request->user();
        abort_unless($admin->tieneRol('admin'), 403);

        if ($pago->estado !== 'pendiente') {
            return back()->with('error', 'Este pago ya fue procesado anteriormente.');
        }

        $datos = $request->validate([
            'accion' => ['required', 'in:confirmar,rechazar'],
        ]);

        $pedido = $pago->pedido;

        DB::transaction(function () use ($admin, $pago, $pedido, $datos) {
            if ($datos['accion'] === 'confirmar') {
                $ahora = now();
                $comprobante = 'B001-' . str_pad((string) $pedido->id, 8, '0', STR_PAD_LEFT);

                $pago->update([
                    'estado'         => 'confirmado',
                    'confirmado_por' => $admin->id,
                    'pagado_en'      => $ahora,
                ]);

                $pedido->update([
                    'estado'             => 'pagado',
                    'numero_comprobante' => $comprobante,
                    'pagado_en'          => $ahora,
                ]);
            } else {
                $pago->update([
                    'estado'         => 'rechazado',
                    'confirmado_por' => $admin->id,
                ]);
            }
        });

        $mensaje = $datos['accion'] === 'confirmar'
            ? 'Pago confirmado y comprobante emitido.'
            : 'Pago rechazado. El cliente podrá registrar otro pago.';

        return redirect()->route('pedidos.show', $pedido)->with('ok', $mensaje);
    }
}