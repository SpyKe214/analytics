<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Analytic extends Model
{
    protected $fillable = [
        'key',
        'user_id',
        'product_id',
        'metadata',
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

    public static function track(string $key, ?int $productId = null, array $metadata = []): void
    {
        self::create([
            'key'        => $key,
            'user_id'    => Auth::id(),
            'product_id' => $productId,
            'metadata'   => $metadata,
        ]);
    }
}