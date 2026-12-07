@extends('layouts.app')

@section('titulo', 'Editar marca')

@section('contenido')
    <h1>Editar marca</h1>
    <form method="POST" action="{{ route('marcas.update', $marca) }}" novalidate>
        @csrf
        @method('PUT')
        @include('marcas._form')
        <div class="acciones">
            <button type="submit">Actualizar</button>
            <a href="{{ route('marcas.index') }}">Cancelar</a>
        </div>
    </form>
@endsection