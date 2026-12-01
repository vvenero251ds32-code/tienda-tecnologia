<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:3', 'max:80', 'unique:categorias,nombre'],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'      => 'El campo :attribute es obligatorio.',
            'min'           => 'El campo :attribute debe tener al menos :min caracteres.',
            'max'           => 'El campo :attribute admite hasta :max caracteres.',
            'nombre.unique' => 'Ya existe una categoría registrada con este nombre.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre de la categoría',
        ];
    }
}