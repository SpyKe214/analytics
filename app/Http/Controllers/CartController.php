<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        try {
            $items = CartItem::with('product.category')->where('user_id', Auth::id())->get();
            $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);
            $units = $items->sum('quantity');

            if ($items->isNotEmpty()) {
                Analytic::track('cart_viewed', null, ['items_count' => $items->count(), 'total' => $total]);
            }

            return view('cart.index', compact('items', 'total', 'units'));
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('products.index')->with('error', 'Error al cargar el carrito.');
        }
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $quantity = $data['quantity'] ?? 1;

        try {
            $item = CartItem::firstOrNew([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
            ]);

            $newQuantity = ($item->exists ? $item->quantity : 0) + $quantity;

            if ($newQuantity > $product->stock) {
                return back()->with('error', "Solo quedan {$product->stock} unidades de {$product->name}.");
            }

            $item->quantity = $newQuantity;
            $item->save();

            Analytic::track('added_to_cart', $product->id, ['quantity' => $quantity, 'price' => $product->price]);

            return redirect()->route('cart.index')->with('success', 'Producto añadido al carrito.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'No se pudo añadir el producto.');
        }
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ((int) $cartItem->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        try {
            if ($data['quantity'] > $cartItem->product->stock) {
                return back()->with('error', "Solo quedan {$cartItem->product->stock} unidades de {$cartItem->product->name}.");
            }

            $before = $cartItem->quantity;
            $cartItem->update(['quantity' => $data['quantity']]);

            Analytic::track('cart_updated', $cartItem->product_id, ['from' => $before, 'to' => $data['quantity']]);

            return back()->with('success', 'Cantidad actualizada.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'No se pudo actualizar la cantidad.');
        }
    }

    public function remove(CartItem $cartItem)
    {
        if ((int) $cartItem->user_id !== (int) Auth::id()) {
            abort(403);
        }

        try {
            Analytic::track('removed_from_cart', $cartItem->product_id, ['quantity' => $cartItem->quantity]);
            $cartItem->delete();

            return back()->with('success', 'Producto eliminado del carrito.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Error al eliminar producto.');
        }
    }

    public function clear()
    {
        try {
            $count = CartItem::where('user_id', Auth::id())->count();
            CartItem::where('user_id', Auth::id())->delete();

            if ($count > 0) {
                Analytic::track('cart_cleared', null, ['items_count' => $count]);
            }

            return back()->with('success', 'Carrito vaciado.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'No se pudo vaciar el carrito.');
        }
    }
}
