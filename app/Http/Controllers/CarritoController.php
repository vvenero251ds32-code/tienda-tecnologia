<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\CarritoDetalle;
use App\Models\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    private function obtenerCarrito(Request $request): Carrito
    {
        return Carrito::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);
    }

    public function index(Request $request)
    {
        $carrito = $this->obtenerCarrito($request);

        $detalles = $carrito->detalles()
            ->with(['producto.categoria', 'producto.marca'])
            ->orderBy('id')
            ->get();

        $total = $detalles->sum(function (CarritoDetalle $detalle) {
            return $detalle->cantidad * $detalle->producto->precio_vigente;
        });

        return view('carrito.index', compact('carrito', 'detalles', 'total'));
    }

    public function agregar(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'cantidad' => ['nullable', 'integer', 'min:1'],
        ]);

        $cantidad = (int) ($datos['cantidad'] ?? 1);

        if (! $producto->activo) {
            return back()->with('error', 'Este producto no se encuentra disponible actualmente.');
        }

        if ($producto->stock < 1) {
            return back()->with('error', 'El producto está agotado.');
        }

        $carrito = $this->obtenerCarrito($request);

        $detalle = $carrito->detalles()
            ->where('producto_id', $producto->id)
            ->first();

        $nuevaCantidad = ($detalle ? $detalle->cantidad : 0) + $cantidad;

        if ($nuevaCantidad > $producto->stock) {
            return back()->with(
                'error',
                "Stock insuficiente. Solo quedan {$producto->stock} unidad(es) disponible(s)."
            );
        }

        if ($detalle) {
            $detalle->update(['cantidad' => $nuevaCantidad]);
        } else {
            $carrito->detalles()->create([
                'producto_id' => $producto->id,
                'cantidad'    => $nuevaCantidad,
            ]);
        }

        return redirect()->route('carrito.index')
            ->with('ok', "«{$producto->nombre}» agregado al carrito.");
    }

    public function actualizar(Request $request, CarritoDetalle $detalle)
    {
        abort_unless($detalle->carrito->user_id === $request->user()->id, 403);

        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1'],
        ], [
            'cantidad.required' => 'Indica una cantidad.',
            'cantidad.integer'  => 'La cantidad debe ser un número entero.',
            'cantidad.min'      => 'La cantidad mínima es 1.',
        ]);

        $producto = $detalle->producto;

        if (! $producto->activo) {
            return back()->with('error', 'Este producto ya no está activo. Quítalo del carrito.');
        }

        if ($datos['cantidad'] > $producto->stock) {
            return back()->with(
                'error',
                "Solo hay {$producto->stock} unidad(es) disponible(s) de {$producto->nombre}."
            );
        }

        $detalle->update(['cantidad' => (int) $datos['cantidad']]);

        return redirect()->route('carrito.index')
            ->with('ok', 'Cantidad actualizada.');
    }

    public function eliminar(Request $request, CarritoDetalle $detalle)
    {
        abort_unless($detalle->carrito->user_id === $request->user()->id, 403);

        $detalle->delete();

        return redirect()->route('carrito.index')
            ->with('ok', 'Producto quitado del carrito.');
    }

    public function vaciar(Request $request)
    {
        $carrito = $this->obtenerCarrito($request);
        $carrito->detalles()->delete();

        return redirect()->route('carrito.index')
            ->with('ok', 'Carrito vaciado.');
    }
}