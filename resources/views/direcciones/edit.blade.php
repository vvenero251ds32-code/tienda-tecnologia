@extends('layouts.app')

@section('titulo', 'Editar dirección')

@section('contenido')
    <h1>Editar dirección</h1>
    <form method="POST" action="{{ route('direcciones.update', $direccion) }}" novalidate>
        @csrf
        @method('PUT')
        @include('direcciones._form')
        <div class="acciones">
            <button type="submit">Actualizar</button>
            <a href="{{ route('direcciones.index') }}">Cancelar</a>
        </div>
    </form>
@endsection