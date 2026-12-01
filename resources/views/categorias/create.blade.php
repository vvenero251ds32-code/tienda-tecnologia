@extends('layouts.app')

@section('titulo', 'Registrar categoría')

@section('contenido')
    <h1>Registrar categoría</h1>

    <form method="POST" action="{{ route('categorias.store') }}" novalidate>
        @csrf
        @include('categorias._form')

        <div class="acciones">
            <button type="submit">Guardar categoría</button>
            <a href="{{ route('categorias.index') }}">Cancelar</a>
        </div>
    </form>
@endsection