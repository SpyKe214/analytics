<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Analytic;
use App\Models\ExceptionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        try {
            $items = CartItem::with('product')->where('user_id', Auth::id())->get();
            $total = $items->sum(fn($item) => $item->product->price * $item->quantity);

            if ($items->isNotEmpty()) {
                Analytic::track('cart_viewed', null, ['items_count' => $items->count(), 'total' => $total]);
            }

            return view('cart.index', compact('items', 'total'));
        } catch (\Throwable $e) {
            ExceptionLog::record('CartController@index', $e);
            return back()->with('error', 'Error al cargar el carrito.');
        }
    }

    public function add(Request $request, Product $product)
    {
        try {
            $item = CartItem::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            if ($item) {
                $item->increment('quantity');
            } else {
                CartItem::create([
                    'user_id'    => Auth::id(),
                    'product_id' => $product->id,
                    'quantity'   => 1,
                ]);
            }

            Analytic::track('added_to_cart', $product->id, ['price' => $product->price]);

            return redirect()->route('cart.index')->with('success', 'Producto añadido al carrito.');
        } catch (\Throwable $e) {
            ExceptionLog::record('CartController@add', $e);
            return back()->with('error', 'No se pudo añadir el producto.');
        }
    }

    public function remove(CartItem $cartItem)
    {
        try {
            if ($cartItem->user_id === Auth::id()) {
                Analytic::track('removed_from_cart', $cartItem->product_id);
                $cartItem->delete();
            }
            return back()->with('success', 'Producto eliminado del carrito.');
        } catch (\Throwable $e) {
            ExceptionLog::record('CartController@remove', $e);
            return back()->with('error', 'Error al eliminar producto.');
        }
    }
}