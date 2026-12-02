<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $estado = $request->input('estado', 'activas');

        $categorias = Categoria::query()
            ->when($estado === 'activas', fn ($q) => $q->activas())
            ->when($estado === 'inactivas', fn ($q) => $q->inactivas())
            ->when($buscar, function ($q, $buscar) {
                $q->where('nombre', 'ilike', "%$buscar%");
            })

            ->withCount('productos')
            ->orderBy('nombre')
            ->simplePaginate(10)
            ->withQueryString();

        return view('categorias.index', compact('categorias', 'buscar', 'estado'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categorias.create', [
            'categoria' => new Categoria(['activo' => true]),
        ]);
    }

    public function store(StoreCategoriaRequest $request)
    {
        $datos = $request->validated();
        $datos['nombre'] = trim($datos['nombre']);
        $datos['activo'] = $request->boolean('activo');

        Categoria::create($datos);

        return redirect()->route('categorias.index')
            ->with('ok', 'Categoría registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        $productos = $categoria->productos()
            ->with('marca')
            ->orderBy('nombre')
            ->take(10)
            ->get();

        return view('categorias.show', [
            'categoria' => $categoria->loadCount('productos'),
            'productos' => $productos,
        ]);
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        $datos = $request->validated();
        $datos['nombre'] = trim($datos['nombre']);
        $datos['activo'] = $request->boolean('activo');

        $categoria->update($datos);

        return redirect()->route('categorias.show', $categoria)
            ->with('ok', 'Datos de la categoría actualizados.');
    }

    public function cambiarEstado(Categoria $categoria)
    {
        $categoria->update(['activo' => ! $categoria->activo]);

        if ($categoria->activo) {
            return back()->with('ok', 'Categoría activada.');
        }

        $productosActivos = $categoria->productos()
            ->where('activo', true)
            ->count();

        $aviso = 'Categoría desactivada: ya no aparecerá para nuevos registros.';
        if ($productosActivos > 0) {
            $aviso .= " Tiene $productosActivos productos activos asociados.";
        }

        return back()->with('ok', $aviso);
    }
}
