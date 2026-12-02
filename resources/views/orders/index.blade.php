@extends('layout')

@section('content')
<h2>Mis Pedidos</h2>
@forelse($orders as $order)
    <div class="card">
        <div style="display:flex; justify-content:space-between;">
            <strong>Pedido #{{ $order->id }} ({{ $order->created_at->format('d/m/Y H:i') }})</strong>
            <span>Estado de envío: <strong>{{ strtoupper($order->status) }}</strong></span>
        </div>
        <ul>
            @foreach($order->items as $item)
                <li>{{ $item->product->name }} - {{ $item->quantity }} uds. x {{ number_format($item->price, 2) }} €</li>
            @endforeach
        </ul>
        <strong>Total pagado: {{ number_format($order->total, 2) }} €</strong>

        @if($order->status === 'pendiente')
            <form action="{{ route('orders.cancel', $order) }}" method="POST" style="margin-top: 10px;" onsubmit="return confirm('¿Seguro que quieres cancelar este pedido?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-danger">Cancelar pedido</button>
            </form>
        @endif
    </div>
@empty
    <p>Aún no has realizado ninguna compra.</p>
@endforelse
@endsection