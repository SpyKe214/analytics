<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Analytic;
use App\Models\ExceptionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        try {
            $orders = Order::with('items.product')->where('user_id', Auth::id())->latest()->get();
            return view('orders.index', compact('orders'));
        } catch (\Throwable $e) {
            ExceptionLog::record('OrderController@index', $e);
            return back()->with('error', 'Error al cargar tus pedidos.');
        }
    }

    public function checkout()
    {
        try {
            $items = CartItem::with('product')->where('user_id', Auth::id())->get();

            if ($items->isEmpty()) {
                return back()->with('error', 'Tu carrito está vacío.');
            }

            DB::transaction(function () use ($items) {
                $total = $items->sum(fn($i) => $i->product->price * $i->quantity);

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'total'   => $total,
                    'status'  => 'pendiente',
                ]);

                foreach ($items as $item) {
                    if ($item->product->stock < $item->quantity) {
                        throw new \Exception("Stock insuficiente para {$item->product->name}");
                    }

                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $item->product_id,
                        'quantity'   => $item->quantity,
                        'price'      => $item->product->price,
                    ]);

                    $item->product->decrement('stock', $item->quantity);

                    Analytic::track('product_purchased', $item->product_id, [
                        'order_id' => $order->id,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->product->price * $item->quantity,
                    ]);
                }

                Analytic::track('order_completed', null, ['order_id' => $order->id, 'total' => $total]);
                CartItem::where('user_id', Auth::id())->delete();
            });

            return redirect()->route('orders.index')->with('success', '¡Compra realizada con éxito!');
        } catch (\Throwable $e) {
            ExceptionLog::record('OrderController@checkout', $e);
            return back()->with('error', 'Error en la compra: ' . $e->getMessage());
        }
    }

    public function cancel(Order $order)
    {
        try {
            if ($order->user_id !== Auth::id()) {
                return back()->with('error', 'No tienes permiso para cancelar este pedido.');
            }

            if ($order->status !== 'pendiente') {
                return back()->with('error', 'Solo se pueden cancelar pedidos en estado pendiente.');
            }

            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->quantity);
                }

                $order->update(['status' => 'cancelado']);

                Analytic::track('order_cancelled', null, [
                    'order_id' => $order->id,
                    'total'    => $order->total,
                ]);
            });

            return back()->with('success', 'Pedido #' . $order->id . ' cancelado y stock restaurado.');
        } catch (\Throwable $e) {
            ExceptionLog::record('OrderController@cancel', $e);
            return back()->with('error', 'Error al cancelar el pedido.');
        }
    }
}