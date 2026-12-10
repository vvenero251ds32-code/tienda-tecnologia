<?php

namespace App\Http\Requests;

use App\Models\Carrito;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'direccion_id' => [
                'required',
                'integer',
                Rule::exists('direcciones', 'id')
                    ->where('user_id', $this->user()->id)
                    ->whereNull('deleted_at'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'direccion_id.required' => 'Selecciona una dirección de envío.',
            'direccion_id.integer'  => 'La dirección seleccionada no es válida.',
            'direccion_id.exists'   => 'La dirección seleccionada no pertenece a tu cuenta o fue eliminada.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $carrito = Carrito::where('user_id', $this->user()->id)
                ->with('detalles.producto')
                ->first();

            if (! $carrito || $carrito->detalles->isEmpty()) {
                $validator->errors()->add('direccion_id', 'Tu carrito está vacío. Agrega productos antes de confirmar.');
                return;
            }

            foreach ($carrito->detalles as $item) {
                $producto = $item->producto;

                if (! $producto || ! $producto->activo) {
                    $validator->errors()->add(
                        'direccion_id',
                        "El producto «{$producto?->nombre}» ya no está disponible."
                    );
                } elseif ($item->cantidad > $producto->stock) {
                    $validator->errors()->add(
                        'direccion_id',
                        "Stock insuficiente para «{$producto->nombre}» (disponible: {$producto->stock})."
                    );
                }
            }
        });
    }
}