@extends('layout')

@section('content')
<div class="card">
    @if($product->category)
        <a href="{{ route('categories.show', $product->category) }}" class="tag">Categoría: {{ $product->category->name }}</a>
    @endif
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->description }}</p>
    <h2>{{ number_format($product->price, 2) }} €</h2>

    @if($product->stock === 0)
        <p class="stock-out">Producto agotado</p>
    @else
        <p class="{{ $product->stock <= 5 ? 'stock-low' : '' }}">Unidades disponibles: {{ $product->stock }}</p>
    @endif

    @auth
        <form action="{{ route('cart.add', $product) }}" method="POST" style="display:flex; gap:10px; align-items:center;">
            @csrf
            <label for="quantity">Cantidad</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" style="width:80px; margin:0;" @disabled($product->stock === 0)>
            <button type="submit" @disabled($product->stock === 0)>🛒 Añadir al carrito</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Inicia sesión</a> para comprar este producto.</p>
    @endauth
</div>

@if($related->isNotEmpty())
    <h3>Más productos de {{ $product->category->name }}</h3>
    <div class="grid">
        @foreach($related as $item)
            <div class="card">
                <h4 style="margin-top:0;">{{ $item->name }}</h4>
                <p><strong>{{ number_format($item->price, 2) }} €</strong></p>
                <a href="{{ route('products.show', $item) }}" class="btn">Ver detalle</a>
            </div>
        @endforeach
    </div>
@endif
@endsection
