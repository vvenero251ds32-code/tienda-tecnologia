<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Direccion;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use App\Http\Requests\StorePedidoRequest;
use Illuminate\Support\Facades\Gate;


class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha'  => ['nullable', 'date_format:Y-m-d'],
            'estado' => ['nullable', Rule::in(Pedido::ESTADOS)],
            'buscar' => ['nullable', 'string', 'max:100'],
        ], [
            'fecha.date_format' => 'La fecha del filtro no es válida.',
            'estado.in'         => 'El estado del filtro no es válido.',
        ]);

        $estado = (string) $request->query('estado', '');
        $dia = $request->filled('fecha')
            ? Carbon::parse($request->input('fecha'))
            : today();

        $delDia = Pedido::query()
            ->visiblesPara($request->user())
            ->whereBetween('created_at', [
                $dia->copy()->startOfDay(),
                $dia->copy()->endOfDay(),
            ])
            ->get();

        $resumenDia = [
            'total'       => $delDia->count(),
            'pendientes'  => $delDia->where('estado', 'pendiente')->count(),
            'por_enviar'  => $delDia->where('estado', 'pagado')->count(),
            'despachados' => $delDia->whereIn('estado', ['enviado', 'entregado'])->count(),
            'monto'       => $delDia->where('estado', '!=', 'cancelado')->sum('total'),
        ];

        $pedidos = Pedido::query()
            ->visiblesPara($request->user())
            ->with(['direccion', 'user'])
            ->withCount('detalles')
            ->when($request->filled('fecha'), function ($q) use ($dia) {
                $q->whereBetween('created_at', [
                    $dia->copy()->startOfDay(),
                    $dia->copy()->endOfDay(),
                ]);
            })
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->input('estado')))
            ->when($request->filled('buscar') && $request->user()->tieneRol('admin'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->whereHas('user', function ($u) use ($buscar) {
                    $u->where(function ($u) use ($buscar) {
                        $u->where('name', 'ilike', "%{$buscar}%")
                          ->orWhere('documento_identidad', 'like', "{$buscar}%");
                    });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pedidos.index', [
            'pedidos'    => $pedidos,
            'estado'     => $estado,
            'dia'        => $dia,
            'anterior'   => $dia->copy()->subDay(),
            'siguiente'  => $dia->copy()->addDay(),
            'resumenDia' => $resumenDia,
        ]);
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $carrito = Carrito::where('user_id', $user->id)->first();

        $detalles = $carrito
            ? $carrito->detalles()->with(['producto.marca'])->orderBy('id')->get()
            : collect();

        if ($detalles->isEmpty()) {
            return redirect()->route('carrito.index')
                ->with('error', 'Tu carrito está vacío. Agrega productos antes de confirmar un pedido.');
        }

        $direcciones = $user->direcciones()
            ->orderByDesc('es_principal')
            ->orderByDesc('id')
            ->get();

        if ($direcciones->isEmpty()) {
            return redirect()->route('direcciones.create')
                ->with('error', 'Registra primero una dirección de envío para continuar con tu compra.');
        }

        $total = $detalles->sum(fn ($d) => $d->cantidad * $d->producto->precio_vigente);
        $impuestos = round($total - ($total / 1.18), 2);
        $subtotal = $total;

        return view('pedidos.create', compact('detalles', 'direcciones', 'subtotal', 'impuestos', 'total'));
    }

    public function store(StorePedidoRequest $request)
    {
        $user = $request->user();

        $datos = $request->validated();
        $direccion = Direccion::findOrFail($datos['direccion_id']);

        $carrito = Carrito::where('user_id', $user->id)->first();
        if (! $carrito) {
            return redirect()->route('carrito.index')
                ->with('error', 'No se encontró un carrito activo.');
        }

        try {
            $pedido = DB::transaction(function () use ($user, $carrito, $direccion) {
                $detallesCarrito = $carrito->detalles()->with('producto')->get();

                if ($detallesCarrito->isEmpty()) {
                    throw new \RuntimeException('Tu carrito está vacío.');
                }

                $totalBruto = 0;
                $lineas = [];

                foreach ($detallesCarrito as $item) {
                    // Bloquea fila de producto para evitar sobreventa concurrente
                    $producto = Producto::where('id', $item->producto_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (! $producto->activo) {
                        throw new \RuntimeException("El producto «{$producto->nombre}» ya no está disponible.");
                    }

                    if ($item->cantidad > $producto->stock) {
                        throw new \RuntimeException(
                            "Stock insuficiente para «{$producto->nombre}» (disponible: {$producto->stock})."
                        );
                    }

                    $precioRegular = (float) $producto->precio_regular;
                    $precioAplicado = (float) $producto->precio_vigente;
                    $subtotalLinea = round($item->cantidad * $precioAplicado, 2);
                    $totalBruto = round($totalBruto + $subtotalLinea, 2);

                    $lineas[] = [
                        'producto'                 => $producto,
                        'sku_producto'             => $producto->sku,
                        'nombre_producto'          => $producto->nombre,
                        'cantidad'                 => $item->cantidad,
                        'precio_regular_unitario'  => $precioRegular,
                        'precio_unitario_aplicado' => $precioAplicado,
                        'meses_garantia_aplicados' => $producto->meses_garantia,
                        'subtotal_linea'           => $subtotalLinea,
                    ];
                }

               $subtotal = $totalBruto;
                $tasaImpuesto = 18.00;
                $impuestos = round($totalBruto - ($totalBruto / 1.18), 2);
                $total = $totalBruto;

                $pedido = Pedido::create([
                    'user_id'         => $user->id,
                    'direccion_id'    => $direccion->id,
                    'subtotal'        => $subtotal,
                    'descuento_total' => 0,
                    'costo_envio'     => 0,
                    'impuestos'       => $impuestos,
                    'tasa_impuesto'   => $tasaImpuesto,
                    'total'           => $total,
                    'estado'          => 'pendiente',
                ]);

                foreach ($lineas as $linea) {
                    $producto = $linea['producto'];
                    unset($linea['producto']);
                    $linea['producto_id'] = $producto->id;

                    $pedido->detalles()->create($linea);

                    // Descuenta stock
                    $producto->decrement('stock', $linea['cantidad']);
                }

                // Vacía el carrito
                $carrito->detalles()->delete();

                return $pedido;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('carrito.index')->with('error', $e->getMessage());
        }

        return redirect()->route('pedidos.show', $pedido)
            ->with('ok', "Pedido #{$pedido->id} registrado correctamente. Ahora puedes registrar su pago.");
    }

    public function show(Request $request, Pedido $pedido)
    {
        $user = $request->user();
        Gate::authorize('view', $pedido);

        $pedido->load(['user', 'direccion', 'detalles.producto', 'pagos.validador']);

        return view('pedidos.show', compact('pedido'));
    }

    public function actualizarEstado(Request $request, Pedido $pedido)
    {
        Gate::authorize('cambiarEstado', $pedido);

        $datos = $request->validate([
            'estado'             => ['required', 'in:enviado,entregado,cancelado'],
            'empresa_envio'      => ['required_if:estado,enviado', 'nullable', 'string', 'max:100'],
            'codigo_seguimiento' => ['required_if:estado,enviado', 'nullable', 'string', 'max:100'],
        ], [
            'empresa_envio.required_if'      => 'Indica la empresa de envío para despachar el pedido.',
            'codigo_seguimiento.required_if' => 'Indica el código de seguimiento del envío.',
        ]);

        $nuevoEstado = $datos['estado'];

        if (! in_array($nuevoEstado, $pedido->transicionesPermitidas(), true)) {
            return back()->with('error',
                "No se puede pasar un pedido de «{$pedido->estado}» a «{$nuevoEstado}».");
        }

        DB::transaction(function () use ($pedido, $nuevoEstado, $datos) {
            if ($nuevoEstado === 'enviado') {
                $pedido->update([
                    'estado'             => 'enviado',
                    'empresa_envio'      => trim($datos['empresa_envio']),
                    'codigo_seguimiento' => trim($datos['codigo_seguimiento']),
                    'enviado_en'         => now(),
                ]);
            } elseif ($nuevoEstado === 'entregado') {
                $pedido->update([
                    'estado'       => 'entregado',
                    'entregado_en' => now(),
                ]);
            } elseif ($nuevoEstado === 'cancelado') {
                // Restaura el stock de cada producto
                foreach ($pedido->detalles as $detalle) {
                    $detalle->producto()->increment('stock', $detalle->cantidad);
                }

                $pedido->update([
                    'estado'              => 'cancelado',
                    'cancelado_en'        => now(),
                    'comprobante_anulado_en' => $pedido->numero_comprobante ? now() : null,
                ]);
            }
        });

        return redirect()->route('pedidos.show', $pedido)
            ->with('ok', "Estado del pedido actualizado a «{$nuevoEstado}».");
    }
}