@extends('layout')

@section('content')
<div class="chips">
    <a href="{{ route('products.index') }}" class="chip {{ $selected ? '' : 'active' }}">Todas</a>
    @foreach($categories as $cat)
        <a href="{{ route('categories.show', $cat) }}" class="chip {{ $selected?->id === $cat->id ? 'active' : '' }}">
            {{ $cat->name }} ({{ $cat->products_count }})
        </a>
    @endforeach
</div>

@if($selected?->description)
    <p style="color:#64748b;">{{ $selected->description }}</p>
@endif

<div class="card">
    <form method="GET" action="{{ route('products.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <input type="text" name="search" placeholder="Buscar producto..." value="{{ request('search') }}" style="margin:0;">
        <select name="category" style="margin:0;">
            <option value="">Todas las categorías</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" {{ $selected?->id === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <input type="number" name="max_price" placeholder="Precio máx (€)" value="{{ request('max_price') }}" min="0" step="0.01" style="margin:0;">
        <button type="submit">Filtrar</button>
        <a href="{{ route('products.index') }}" class="btn btn-gray">Limpiar</a>
    </form>
</div>

<div class="grid">
    @forelse($products as $product)
        <div class="card">
            @if($product->category)
                <a href="{{ route('categories.show', $product->category) }}" class="tag">{{ $product->category->name }}</a>
            @endif
            <h3>{{ $product->name }}</h3>
            <p>
                <strong>{{ number_format($product->price, 2) }} €</strong>
                @if($product->stock === 0)
                    <span class="stock-out">· Agotado</span>
                @elseif($product->stock <= 5)
                    <span class="stock-low">· ¡Últimas {{ $product->stock }} uds!</span>
                @else
                    · Stock: {{ $product->stock }}
                @endif
            </p>
            <a href="{{ route('products.show', $product) }}" class="btn">Ver detalle</a>
        </div>
    @empty
        <p>No se encontraron productos con esos filtros.</p>
    @endforelse
</div>
@endsection
