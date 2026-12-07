<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMarcaRequest;
use App\Http\Requests\UpdateMarcaRequest;
use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $estado = $request->query('estado', '');

        $marcas = Marca::withCount('productos')
            ->when($buscar !== '', fn ($q) => $q->where('nombre', 'ilike', "%{$buscar}%"))
            ->when($estado === '1', fn ($q) => $q->where('activo', true))
            ->when($estado === '0', fn ($q) => $q->where('activo', false))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('marcas.index', compact('marcas', 'buscar', 'estado'));
    }

    public function create()
    {
        return view('marcas.create', ['marca' => new Marca()]);
    }

    public function store(StoreMarcaRequest $request)
    {
        Marca::create($request->validated());

        return redirect()->route('marcas.index')
            ->with('ok', 'Marca registrada correctamente.');
    }

    public function show(Marca $marca)
    {
        $marca->loadCount('productos');
        $productos = $marca->productos()
            ->with('categoria')
            ->orderBy('nombre')
            ->paginate(10);

        return view('marcas.show', compact('marca', 'productos'));
    }

    public function edit(Marca $marca)
    {
        return view('marcas.edit', compact('marca'));
    }

    public function update(UpdateMarcaRequest $request, Marca $marca)
    {
        $marca->update($request->validated());

        return redirect()->route('marcas.index')
            ->with('ok', 'Marca actualizada correctamente.');
    }

    public function cambiarEstado(Marca $marca)
    {
        if ($marca->activo && $marca->productos()->where('activo', true)->exists()) {
            return back()->with(
                'error',
                'No se puede desactivar la marca porque tiene productos activos asociados.'
            );
        }

        $marca->update(['activo' => ! $marca->activo]);

        $mensaje = $marca->activo ? 'Marca activada.' : 'Marca desactivada.';

        return redirect()->route('marcas.index')->with('ok', $mensaje);
    }
}