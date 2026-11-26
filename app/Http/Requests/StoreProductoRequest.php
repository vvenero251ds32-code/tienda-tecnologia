<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categoria_id'   => ['required', 'exists:categorias,id'],
            'marca_id'       => ['required', 'exists:marcas,id'],
            'sku'            => ['required', 'string', 'max:50', 'unique:productos,sku'],
            'nombre'         => ['required', 'string', 'max:200'],
            'modelo'         => ['nullable', 'string', 'max:100'],
            'descripcion'    => ['nullable', 'string'],
            'meses_garantia' => ['required', 'integer', 'min:0', 'max:120'],
            'precio_regular' => ['required', 'numeric', 'min:0.01'],
            'precio_oferta'  => ['nullable', 'numeric', 'min:0.01', 'lt:precio_regular'],
            'inicio_oferta'  => ['nullable', 'date'],
            'fin_oferta'     => ['nullable', 'date', 'after_or_equal:inicio_oferta'],
            'stock'          => ['required', 'integer', 'min:0'],
            'activo'         => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'                  => 'El campo :attribute es obligatorio.',
            'max'                       => 'El campo :attribute admite hasta :max caracteres.',
            'min'                       => 'El campo :attribute debe ser como mínimo :min.',
            'integer'                   => 'El campo :attribute debe ser un número entero.',
            'numeric'                   => 'El campo :attribute debe ser un valor numérico.',
            'exists'                    => 'La opción seleccionada en :attribute no es válida.',
            'sku.unique'                => 'Ya existe un producto registrado con este SKU.',
            'precio_oferta.lt'          => 'El precio de oferta debe ser menor al precio regular.',
            'fin_oferta.after_or_equal' => 'La fecha de fin de oferta no puede ser anterior al inicio.',
        ];
    }

    public function attributes(): array
    {
        return [
            'categoria_id'   => 'categoría',
            'marca_id'       => 'marca',
            'sku'            => 'SKU',
            'meses_garantia' => 'meses de garantía',
            'precio_regular' => 'precio regular',
            'precio_oferta'  => 'precio de oferta',
            'inicio_oferta'  => 'inicio de oferta',
            'fin_oferta'     => 'fin de oferta',
        ];
    }
}