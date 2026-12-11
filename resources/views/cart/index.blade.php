@extends('layout')

@section('content')
<div class="card">
    <h2>Tu Carrito de Compra</h2>

    @if($items->isEmpty())
        <p>El carrito está vacío.</p>
        <a href="{{ route('products.index') }}" class="btn">Ir a la tienda</a>
    @else
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>
                            <a href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a><br>
                            <small style="color:#64748b;">{{ $item->product->category?->name }}</small>
                            @if($item->quantity > $item->product->stock)
                                <br><small class="stock-out">Solo quedan {{ $item->product->stock }} uds.</small>
                            @endif
                        </td>
                        <td>{{ number_format($item->product->price, 2) }} €</td>
                        <td>
                            <form action="{{ route('cart.update', $item) }}" method="POST" style="display:flex; gap:6px; align-items:center;">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $item->product->stock) }}" style="width:70px; margin:0;">
                                <button type="submit" class="btn-gray">Actualizar</button>
                            </form>
                        </td>
                        <td><strong>{{ number_format($item->product->price * $item->quantity, 2) }} €</strong></td>
                        <td>
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Quitar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px; flex-wrap:wrap; gap:10px;">
            <div>
                <div>{{ $units }} {{ $units === 1 ? 'unidad' : 'unidades' }}</div>
                <h3 style="margin:5px 0;">Total: {{ number_format($total, 2) }} €</h3>
            </div>
            <div style="display:flex; gap:10px;">
                <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('¿Vaciar el carrito?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Vaciar carrito</button>
                </form>
                <a href="{{ route('products.index') }}" class="btn btn-gray">Seguir comprando</a>
                <form action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background:#16a34a;">✅ Confirmar Compra</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
