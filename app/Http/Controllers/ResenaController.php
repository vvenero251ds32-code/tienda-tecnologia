<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Resena;
use Illuminate\Http\Request;

class ResenaController extends Controller
{
    public function store(Request $request, Producto $producto)
    {
        $user = $request->user();

        $comproYRecibio = Pedido::where('user_id', $user->id)
            ->where('estado', 'entregado')
            ->whereHas('detalles', fn ($q) => $q->where('producto_id', $producto->id))
            ->exists();

        if (! $comproYRecibio) {
            return back()->with('error', 'Solo puedes reseñar productos de pedidos que ya hayas recibido.');
        }

        $datos = $request->validate([
            'calificacion' => ['required', 'integer', 'between:1,5'],
            'comentario'   => ['nullable', 'string', 'max:1000'],
        ], [
            'calificacion.required' => 'Selecciona una calificación de 1 a 5 estrellas.',
            'calificacion.between'  => 'La calificación debe estar entre 1 y 5.',
        ]);

        Resena::updateOrCreate(
            [
                'user_id'     => $user->id,
                'producto_id' => $producto->id,
            ],
            [
                'calificacion' => $datos['calificacion'],
                'comentario'   => filled($datos['comentario'] ?? null) ? trim($datos['comentario']) : null,
            ]
        );

        return redirect()
            ->route('productos.show', $producto)
            ->with('ok', 'Tu reseña ha sido publicada.');
    }

    public function destroy(Request $request, Resena $resena)
    {
        $user = $request->user();
        abort_unless($user->tieneRol('admin') || $resena->user_id === $user->id, 403);

        $producto = $resena->producto;
        $resena->delete();

        return redirect()
            ->route('productos.show', $producto)
            ->with('ok', 'Reseña eliminada.');
    }
}