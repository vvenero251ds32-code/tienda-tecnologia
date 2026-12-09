<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDireccionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'calle'         => ['required', 'string', 'max:200'],
            'ciudad'        => ['required', 'string', 'max:100'],
            'referencia'    => ['nullable', 'string', 'max:255'],
            'codigo_postal' => ['nullable', 'string', 'max:20'],
            'es_principal'  => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'calle.required'    => 'Escribe la dirección o calle.',
            'calle.max'         => 'La calle no puede superar los 200 caracteres.',
            'ciudad.required'   => 'Escribe la ciudad o distrito.',
            'ciudad.max'        => 'La ciudad no puede superar los 100 caracteres.',
            'referencia.max'    => 'La referencia no puede superar los 255 caracteres.',
            'codigo_postal.max' => 'El código postal no puede superar los 20 caracteres.',
        ];
    }
}
