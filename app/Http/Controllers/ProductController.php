<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Analytic;
use App\Models\ExceptionLog;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Product::query();

            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
                Analytic::track('product_searched', null, ['term' => $request->search]);
            }

            if ($request->filled('category')) {
                $query->where('category', $request->category);
                Analytic::track('category_filtered', null, ['category' => $request->category]);
            }

            if ($request->filled('max_price')) {
                $query->where('price', '<=', $request->max_price);
                Analytic::track('price_filtered', null, ['max_price' => $request->max_price]);
            }

            $products = $query->get();
            $categories = Product::select('category')->distinct()->pluck('category');

            return view('products.index', compact('products', 'categories'));
        } catch (\Throwable $e) {
            ExceptionLog::record('ProductController@index', $e);
            return view('products.index', ['products' => collect(), 'categories' => collect()])
                ->with('error', 'Error al cargar el catálogo.');
        }
    }

    public function show(Product $product)
    {
        try {
            Analytic::track('product_viewed', $product->id, ['name' => $product->name]);

            return view('products.show', compact('product'));
        } catch (\Throwable $e) {
            ExceptionLog::record('ProductController@show', $e);
            return redirect()->route('products.index')->with('error', 'Producto no disponible.');
        }
    }
}