<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegistroClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                => ['required', 'string', 'max:120'],
            'documento_identidad' => ['required', 'string', 'min:8', 'max:20', 'unique:users,documento_identidad'],
            'telefono'            => ['nullable', 'string', 'max:30'],
            'email'               => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password'            => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                => 'Escribe tu nombre completo.',
            'documento_identidad.required' => 'Ingresa tu DNI o documento de identidad.',
            'documento_identidad.min'      => 'El documento debe tener al menos 8 caracteres.',
            'documento_identidad.unique'   => 'Este documento de identidad ya está registrado.',
            'email.required'               => 'Escribe tu correo electrónico.',
            'email.email'                  => 'El correo no tiene un formato válido.',
            'email.unique'                 => 'Este correo electrónico ya tiene una cuenta.',
            'password.required'            => 'Crea una contraseña para tu cuenta.',
            'password.confirmed'           => 'Las contraseñas no coinciden.',
            'password.min'                 => 'La contraseña debe tener al menos 8 caracteres.',
        ];
    }
}