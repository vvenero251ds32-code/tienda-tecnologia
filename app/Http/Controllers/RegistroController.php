<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroClienteRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegistroController extends Controller
{
    public function create()
    {
        return view('auth.registro');
    }

    public function store(RegistroClienteRequest $request)
    {
        $datos = $request->validated();

        $usuario = User::create([
            'name'                => trim($datos['name']),
            'documento_identidad' => trim($datos['documento_identidad']),
            'telefono'            => $datos['telefono'] ? trim($datos['telefono']) : null,
            'email'               => strtolower(trim($datos['email'])),
            'password'            => $datos['password'],
            'rol'                 => 'cliente',
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()
            ->route('productos.index')
            ->with('exito', "¡Bienvenido a la tienda, {$usuario->name}! Tu cuenta de cliente fue creada.");
    }
}