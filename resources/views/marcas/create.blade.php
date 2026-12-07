@extends('layouts.app')

@section('titulo', 'Nueva marca')

@section('contenido')
    <h1>Nueva marca</h1>
    <form method="POST" action="{{ route('marcas.store') }}" novalidate>
        @csrf
        @include('marcas._form')
        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('marcas.index') }}">Cancelar</a>
        </div>
    </form>
@endsection