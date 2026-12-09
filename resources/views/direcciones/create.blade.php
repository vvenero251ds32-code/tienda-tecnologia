@extends('layouts.app')

@section('titulo', 'Nueva dirección')

@section('contenido')
    <h1>Nueva dirección</h1>
    <form method="POST" action="{{ route('direcciones.store') }}" novalidate>
        @csrf
        @include('direcciones._form')
        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('direcciones.index') }}">Cancelar</a>
        </div>
    </form>
@endsection