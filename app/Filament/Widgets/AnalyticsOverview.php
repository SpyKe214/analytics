<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\ExceptionLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Vistas de Productos', Analytic::where('key', 'product_viewed')->count())
                ->description('Clics en fichas de producto')
                ->color('info'),
            Stat::make('Añadidos al Carrito', Analytic::where('key', 'added_to_cart')->count())
                ->description('Intención de compra')
                ->color('warning'),
            Stat::make('Compras Completadas', Order::count())
                ->description('Ingresos: ' . number_format(Order::sum('total'), 2) . ' €')
                ->color('success'),
            Stat::make('Errores Registrados', ExceptionLog::count())
                ->description('Excepciones capturadas')
                ->color('danger'),
        ];
    }
}