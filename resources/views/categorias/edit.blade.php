@extends('layouts.app')

@section('titulo', 'Editar categoría')

@section('contenido')
    <h1>Editar categoría</h1>

    <form method="POST" action="{{ route('categorias.update', $categoria) }}" novalidate>
        @csrf
        @method('PUT')
        @include('categorias._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('categorias.show', $categoria) }}">Cancelar</a>
        </div>
    </form>
@endsection