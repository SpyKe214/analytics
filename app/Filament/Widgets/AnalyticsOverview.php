<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\ExceptionLog;
use App\Models\Order;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class AnalyticsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Resumen';

    protected function getStats(): array
    {
        $validOrders = Order::where('status', '!=', 'cancelado');
        $revenue = (float) (clone $validOrders)->sum('total');
        $ordersCount = (clone $validOrders)->count();
        $addedToCart = Analytic::ofKey('added_to_cart')->count();
        $conversion = $addedToCart > 0 ? round($ordersCount / $addedToCart * 100, 1) : 0;
        $errors24h = ExceptionLog::where('created_at', '>=', now()->subDay())->count();

        return [
            Stat::make('Ingresos', number_format($revenue, 2, ',', '.') . ' €')
                ->description($ordersCount . ' pedidos válidos · ' . Order::where('status', 'pendiente')->count() . ' pendientes')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->chart($this->daily(Order::query()))
                ->color('success'),
            Stat::make('Vistas de productos', Analytic::ofKey('product_viewed')->count())
                ->description('Últimos 7 días')
                ->descriptionIcon(Heroicon::OutlinedEye)
                ->chart($this->daily(Analytic::ofKey('product_viewed')))
                ->color('info'),
            Stat::make('Añadidos al carrito', $addedToCart)
                ->description('Conversión carrito → pedido: ' . $conversion . ' %')
                ->descriptionIcon(Heroicon::OutlinedShoppingCart)
                ->chart($this->daily(Analytic::ofKey('added_to_cart')))
                ->color('warning'),
            Stat::make('Usuarios registrados', User::count())
                ->description(User::where('created_at', '>=', now()->subWeek())->count() . ' nuevos esta semana')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('primary'),
            Stat::make('Visitas a páginas', Analytic::ofKey('page_viewed')->count())
                ->description('Páginas de la tienda')
                ->descriptionIcon(Heroicon::OutlinedGlobeAlt)
                ->chart($this->daily(Analytic::ofKey('page_viewed')))
                ->color('gray'),
            Stat::make('Errores (24 h)', $errors24h)
                ->description(ExceptionLog::count() . ' excepciones registradas en total')
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->chart($this->daily(ExceptionLog::query()))
                ->color($errors24h > 0 ? 'danger' : 'success'),
        ];
    }

    private function daily(Builder $query, int $days = 7): array
    {
        $counts = $query
            ->where('created_at', '>=', now()->subDays($days - 1)->startOfDay())
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        return collect(range($days - 1, 0))
            ->map(fn (int $ago) => (int) ($counts[now()->subDays($ago)->toDateString()] ?? 0))
            ->all();
    }
}
