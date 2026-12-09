@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="hero-tienda">
        <h1>Tecnología de alto rendimiento a tu alcance</h1>
        <p>
            Encuentra laptops, periféricos gamer, audio de estudio y componentes con garantía oficial,
            envío seguro a domicilio y comprobante electrónico.
        </p>
        <div class="hero-actions">
            <a href="{{ route('productos.index') }}" role="button" class="btn-claro">Explorar catálogo</a>
            @guest
                <a href="{{ route('login') }}" role="button" class="btn-borde">Iniciar sesión</a>
            @else
                @if (! auth()->user()->tieneRol('admin'))
                    <a href="{{ route('pedidos.index') }}" role="button" class="btn-borde">Mis pedidos</a>
                @endif
            @endguest
        </div>
    </section>

    <div class="grid">
        <article>
            <header><strong>🛡️ Garantía oficial</strong></header>
            <p>Todos nuestros equipos y accesorios cuentan con respaldo técnico y meses de garantía verificada.</p>
        </article>
        <article>
            <header><strong>🚚 Envío con seguimiento</strong></header>
            <p>Gestiona tus direcciones de entrega y rastrea tu pedido en cada etapa hasta tu puerta.</p>
        </article>
        <article>
            <header><strong>💳 Pagos verificados</strong></header>
            <p>Paga al instante o por transferencia bancaria con emisión automática de comprobante.</p>
        </article>
    </div>
@endsection