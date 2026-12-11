<?php

namespace App\Policies;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PedidoPolicy
{
    public function view(User $user, Pedido $pedido): Response
    {
        if ($user->tieneRol('admin') || (int) $pedido->user_id === (int) $user->id) {
            return Response::allow();
        }

        return Response::deny('Este pedido no pertenece a tu cuenta.');
    }

    public function cambiarEstado(User $user, Pedido $pedido): Response
    {
        if (! $user->tieneRol('admin')) {
            return Response::deny('Solo el administrador puede cambiar el estado de un pedido.');
        }

        return Response::allow();
    }
}