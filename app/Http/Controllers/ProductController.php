<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request, ?Category $category = null)
    {
        try {
            $query = Product::with('category');

            $slug = $category?->slug ?? $request->input('category');
            $selected = $slug ? Category::where('slug', $slug)->first() : null;

            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
                Analytic::track('product_searched', null, ['term' => $request->search]);
            }

            if ($selected) {
                $query->where('category_id', $selected->id);
                Analytic::track('category_filtered', null, ['category_id' => $selected->id, 'category' => $selected->name]);
            }

            if ($request->filled('max_price')) {
                $query->where('price', '<=', $request->max_price);
                Analytic::track('price_filtered', null, ['max_price' => $request->max_price]);
            }

            $products = $query->orderBy('name')->get();
            $categories = Category::withCount('products')->orderBy('name')->get();

            return view('products.index', compact('products', 'categories', 'selected'));
        } catch (\Throwable $e) {
            report($e);
            session()->now('error', 'Error al cargar el catálogo.');

            return view('products.index', [
                'products'   => collect(),
                'categories' => collect(),
                'selected'   => null,
            ]);
        }
    }

    public function show(Product $product)
    {
        try {
            $product->load('category');
            Analytic::track('product_viewed', $product->id, ['name' => $product->name]);

            $related = Product::where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->take(3)
                ->get();

            return view('products.show', compact('product', 'related'));
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('products.index')->with('error', 'Producto no disponible.');
        }
    }
}
