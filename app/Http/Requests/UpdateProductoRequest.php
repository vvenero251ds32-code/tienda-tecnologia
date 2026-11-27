<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateProductoRequest extends StoreProductoRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $reglas['sku'] = [
            'required',
            'string',
            'max:50',
            Rule::unique('productos', 'sku')->ignore($this->route('producto')),
        ];

        return $reglas;
    }
}