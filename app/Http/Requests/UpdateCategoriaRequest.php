<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends StoreCategoriaRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $reglas['nombre'] = [
            'required',
            'string',
            'min:3',
            'max:80',
            Rule::unique('categorias', 'nombre')->ignore($this->route('categoria')),
        ];

        return $reglas;
    }
}