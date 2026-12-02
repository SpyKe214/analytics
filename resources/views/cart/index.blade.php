@extends('layout')

@section('content')
<div class="card">
    <h2>Tu Carrito de Compra</h2>
    @forelse($items as $item)
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #eee; padding:10px 0;">
            <span>{{ $item->product->name }} (x{{ $item->quantity }}) - <strong>{{ number_format($item->product->price * $item->quantity, 2) }} €</strong></span>
            <form action="{{ route('cart.remove', $item) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Quitar</button>
            </form>
        </div>
    @empty
        <p>El carrito está vacío.</p>
    @endforelse

    @if($items->isNotEmpty())
        <h3>Total: {{ number_format($total, 2) }} €</h3>
        <form action="{{ route('checkout') }}" method="POST">
            @csrf
            <button type="submit" style="background:#16a34a;">✅ Confirmar Compra</button>
        </form>
    @endif
</div>
@endsection