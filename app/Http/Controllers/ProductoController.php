<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Http\Request;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $categoriaId = $request->input('categoria_id', '');

        $productos = Producto::query()
            ->with(['categoria', 'marca'])
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where(function ($q) use ($buscar) {
                    $q->where('sku', 'ilike', "$buscar%")
                      ->orWhere('nombre', 'ilike', "%$buscar%")
                      ->orWhere('modelo', 'ilike', "%$buscar%");
                });
            })
            ->when($categoriaId, function ($consulta, $categoriaId) {
                $consulta->where('categoria_id', $categoriaId);
            })
            ->orderBy('nombre')
            ->simplePaginate(12)
            ->withQueryString();

        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        return view('productos.index', compact('productos', 'categorias', 'buscar', 'categoriaId'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        $marcas = Marca::where('activo', true)->orderBy('nombre')->get();

        return view('productos.create', [
            'producto'   => new Producto(['meses_garantia' => 12, 'stock' => 0, 'activo' => true]),
            'categorias' => $categorias,
            'marcas'     => $marcas,
        ]);
    }

    public function store(StoreProductoRequest $request)
    {
        $datos = $request->validated();
        $datos['sku'] = strtoupper(trim($datos['sku']));
        $datos['activo'] = $request->boolean('activo');

        $producto = Producto::create($datos);

        return redirect()->route('productos.show', $producto)
            ->with('ok', 'Producto registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        /** @var \App\Models\User|null $usuario */
        $usuario = Auth::user();

        abort_if(! $producto->activo && (! $usuario || ! $usuario->tieneRol('admin')), 404);

        $producto->load(['categoria', 'marca', 'resenas' => fn ($q) => $q->with('user')->latest()]);

        $puedeResenar = false;
        $miResena = null;

        if ($usuario && $usuario->tieneRol('cliente')) {
            $puedeResenar = Pedido::where('user_id', $usuario->id)
                ->where('estado', 'entregado')
                ->whereHas('detalles', fn ($q) => $q->where('producto_id', $producto->id))
                ->exists();

            $miResena = $producto->resenas->firstWhere('user_id', $usuario->id);
        }

        $promedio = $producto->resenas->avg('calificacion');

        return view('productos.show', compact('producto', 'puedeResenar', 'miResena', 'promedio'));
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        $marcas = Marca::where('activo', true)->orderBy('nombre')->get();

        return view('productos.edit', compact('producto', 'categorias', 'marcas'));
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $datos = $request->validated();
        $datos['sku'] = strtoupper(trim($datos['sku']));
        $datos['activo'] = $request->boolean('activo');

        $producto->update($datos);

        return redirect()->route('productos.show', $producto)
            ->with('ok', 'Datos del producto actualizados.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        if ($producto->pedidoDetalles()->exists() || $producto->carritoDetalles()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar: el producto tiene pedidos o carritos asociados.'
            );
        }

        $producto->delete();

        return redirect()->route('productos.index')
            ->with('ok', 'Producto eliminado del catálogo.');
    }
}
