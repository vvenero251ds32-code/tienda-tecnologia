@extends('layouts.app')

@section('titulo', 'Mis direcciones')

@section('contenido')
    <hgroup>
        <h1>Mis direcciones de envío</h1>
        <p>Administra los lugares donde recibirás tus pedidos</p>
    </hgroup>

    <p><a href="{{ route('direcciones.create') }}" role="button">+ Nueva dirección</a></p>

    @if ($direcciones->isEmpty())
        <article>
            <p>Aún no tienes direcciones de envío registradas.</p>
        </article>
    @else
    <article class="tabla-card">
        <table>
            <thead>
                <tr>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Referencia</th>
                    <th>Tipo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @foreach ($direcciones as $direccion)
                <tr>
                    <td>
                        <strong>{{ $direccion->calle }}</strong>
                        @if ($direccion->codigo_postal)
                            <br><small>CP: {{ $direccion->codigo_postal }}</small>
                        @endif
                    </td>
                    <td>{{ $direccion->ciudad }}</td>
                    <td>{{ $direccion->referencia ?? '—' }}</td>
                    <td>
                        @if ($direccion->es_principal)
                            <mark>Principal</mark>
                        @else
                            Secundaria
                        @endif
                    </td>
                    <td class="acciones">
                        @unless ($direccion->es_principal)
                            <form method="POST" action="{{ route('direcciones.principal', $direccion) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="outline">Hacer principal</button>
                            </form>
                        @endunless
                        <a href="{{ route('direcciones.edit', $direccion) }}">Editar</a>
                        <form method="POST" action="{{ route('direcciones.destroy', $direccion) }}"
                              onsubmit="return confirm('¿Eliminar esta dirección?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="contrast outline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </article>
        
    @endif
@endsection