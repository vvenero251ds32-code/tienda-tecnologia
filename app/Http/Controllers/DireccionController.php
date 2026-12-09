<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDireccionRequest;
use App\Http\Requests\UpdateDireccionRequest;
use App\Models\Direccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DireccionController extends Controller
{
    public function index(Request $request)
    {
        $direcciones = $request->user()
            ->direcciones()
            ->orderByDesc('es_principal')
            ->orderByDesc('id')
            ->get();

        return view('direcciones.index', compact('direcciones'));
    }

    public function create()
    {
        return view('direcciones.create', ['direccion' => new Direccion()]);
    }

    public function store(StoreDireccionRequest $request)
    {
        $user = $request->user();
        $datos = $request->validated();
        $datos['user_id'] = $user->id;

        // Si es su primera dirección o marcó el checkbox, será principal
        $esPrincipal = $request->boolean('es_principal') || ! $user->direcciones()->exists();
        $datos['es_principal'] = $esPrincipal;

        DB::transaction(function () use ($user, $datos, $esPrincipal) {
            if ($esPrincipal) {
                $user->direcciones()->update(['es_principal' => false]);
            }

            Direccion::create($datos);
        });

        return redirect()->route('direcciones.index')
            ->with('ok', 'Dirección registrada correctamente.');
    }

    public function edit(Request $request, Direccion $direccion)
    {
        abort_unless($direccion->user_id === $request->user()->id, 403);

        return view('direcciones.edit', compact('direccion'));
    }

    public function update(UpdateDireccionRequest $request, Direccion $direccion)
    {
        abort_unless($direccion->user_id === $request->user()->id, 403);

        $user = $request->user();
        $datos = $request->validated();
        $esPrincipal = $request->boolean('es_principal');
        $datos['es_principal'] = $esPrincipal;

        DB::transaction(function () use ($user, $direccion, $datos, $esPrincipal) {
            if ($esPrincipal) {
                $user->direcciones()
                    ->where('id', '!=', $direccion->id)
                    ->update(['es_principal' => false]);
            }

            $direccion->update($datos);
        });

        return redirect()->route('direcciones.index')
            ->with('ok', 'Dirección actualizada correctamente.');
    }

    public function marcarPrincipal(Request $request, Direccion $direccion)
    {
        abort_unless($direccion->user_id === $request->user()->id, 403);

        $user = $request->user();

        DB::transaction(function () use ($user, $direccion) {
            $user->direcciones()->update(['es_principal' => false]);
            $direccion->update(['es_principal' => true]);
        });

        return redirect()->route('direcciones.index')
            ->with('ok', 'Dirección principal actualizada.');
    }

    public function destroy(Request $request, Direccion $direccion)
    {
        abort_unless($direccion->user_id === $request->user()->id, 403);

        $user = $request->user();
        $eraPrincipal = $direccion->es_principal;

        DB::transaction(function () use ($user, $direccion, $eraPrincipal) {
            $direccion->update(['es_principal' => false]);
            $direccion->delete();

            // Si eliminó su dirección principal, promueve la más reciente disponible
            if ($eraPrincipal) {
                $siguiente = $user->direcciones()->orderByDesc('id')->first();
                if ($siguiente) {
                    $siguiente->update(['es_principal' => true]);
                }
            }
        });

        return redirect()->route('direcciones.index')
            ->with('ok', 'Dirección eliminada.');
    }
}