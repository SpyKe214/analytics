<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Analytic extends Model
{
    public const EVENTS = [
        'page_viewed'         => 'Página visitada',
        'product_viewed'      => 'Producto visto',
        'product_searched'    => 'Búsqueda',
        'category_filtered'   => 'Filtro por categoría',
        'price_filtered'      => 'Filtro por precio',
        'added_to_cart'       => 'Añadido al carrito',
        'cart_updated'        => 'Cantidad modificada',
        'removed_from_cart'   => 'Quitado del carrito',
        'cart_cleared'        => 'Carrito vaciado',
        'cart_viewed'         => 'Carrito visto',
        'product_purchased'   => 'Producto comprado',
        'order_completed'     => 'Pedido completado',
        'order_cancelled'     => 'Pedido cancelado',
        'user_registered'     => 'Usuario registrado',
        'user_logged_in'      => 'Inicio de sesión',
    ];

    protected $fillable = [
        'key',
        'user_id',
        'product_id',
        'metadata',
        'url',
        'ip',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeOfKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    public static function label(string $key): string
    {
        return self::EVENTS[$key] ?? $key;
    }

    public static function currentRequest(): ?\Illuminate\Http\Request
    {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return null;
        }

        return request();
    }

    public static function track(string $key, ?int $productId = null, array $metadata = []): void
    {
        try {
            $request = self::currentRequest();

            self::create([
                'key'        => $key,
                'user_id'    => Auth::id(),
                'product_id' => $productId,
                'metadata'   => $metadata,
                'url'        => $request?->fullUrl(),
                'ip'         => $request?->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
