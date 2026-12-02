@extends('layout')

@section('content')
<div class="card">
    <small style="color:#64748b;">Categoría: {{ $product->category }}</small>
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->description }}</p>
    <h2>{{ number_format($product->price, 2) }} €</h2>
    <p>Unidades disponibles: {{ $product->stock }}</p>

    @auth
        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <button type="submit">🛒 Añadir al carrito</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Inicia sesión</a> para comprar este producto.</p>
    @endauth
</div>
@endsection