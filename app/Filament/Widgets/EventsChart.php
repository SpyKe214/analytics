<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class EventsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Actividad de la tienda';

    protected ?string $description = 'Vistas de producto, añadidos al carrito y pedidos por día';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '300px';

    public ?string $filter = '14';

    protected function getFilters(): ?array
    {
        return [
            '7' => 'Últimos 7 días',
            '14' => 'Últimos 14 días',
            '30' => 'Últimos 30 días',
        ];
    }

    protected function getData(): array
    {
        $days = (int) ($this->filter ?? 14);
        $series = [
            'product_viewed' => ['Vistas de producto', '#3b82f6'],
            'added_to_cart' => ['Añadidos al carrito', '#f59e0b'],
            'order_completed' => ['Pedidos', '#10b981'],
        ];

        $datasets = [];

        foreach ($series as $key => [$label, $color]) {
            $counts = Analytic::ofKey($key)
                ->where('created_at', '>=', now()->subDays($days - 1)->startOfDay())
                ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
                ->groupBy('day')
                ->pluck('total', 'day');

            $datasets[] = [
                'label' => $label,
                'data' => collect(range($days - 1, 0))
                    ->map(fn (int $ago) => (int) ($counts[now()->subDays($ago)->toDateString()] ?? 0))
                    ->all(),
                'borderColor' => $color,
                'backgroundColor' => $color,
                'tension' => 0.3,
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => collect(range($days - 1, 0))
                ->map(fn (int $ago) => now()->subDays($ago)->format('d/m'))
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
