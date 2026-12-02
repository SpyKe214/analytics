@extends('layout')

@section('content')
<div class="card">
    <form method="GET" action="{{ route('products.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <input type="text" name="search" placeholder="Buscar producto..." value="{{ request('search') }}" style="margin:0;">
        <select name="category" style="margin:0;">
            <option value="">Todas las categorías</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <input type="number" name="max_price" placeholder="Precio máx (€)" value="{{ request('max_price') }}" style="margin:0;">
        <button type="submit">Filtrar</button>
        <a href="{{ route('products.index') }}" class="btn" style="background:#64748b;">Limpiar</a>
    </form>
</div>

<div class="grid">
    @forelse($products as $product)
        <div class="card">
            <small style="color:#64748b;">{{ $product->category }}</small>
            <h3>{{ $product->name }}</h3>
            <p><strong>{{ number_format($product->price, 2) }} €</strong> (Stock: {{ $product->stock }})</p>
            <a href="{{ route('products.show', $product) }}" class="btn">Ver detalle</a>
        </div>
    @empty
        <p>No se encontraron productos con esos filtros.</p>
    @endforelse
</div>
@endsection