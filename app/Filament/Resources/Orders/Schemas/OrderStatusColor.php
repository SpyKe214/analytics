<?php

namespace App\Filament\Resources\Orders\Schemas;

class OrderStatusColor
{
    public static function for(string $status): string
    {
        return match ($status) {
            'pendiente' => 'warning',
            'enviado' => 'info',
            'entregado' => 'success',
            'cancelado' => 'danger',
            default => 'gray',
        };
    }
}
