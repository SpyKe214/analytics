<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExceptionLog extends Model
{
    protected $fillable = [
        'location',
        'message',
        'trace',
    ];

    public static function record(string $location, \Throwable $e): void
    {
        self::create([
            'location' => $location,
            'message'  => $e->getMessage(),
            'trace'    => substr($e->getTraceAsString(), 0, 2000),
        ]);
    }
}