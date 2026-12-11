<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use Filament\Widgets\ChartWidget;

class EventsByTypeChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Eventos por tipo';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $rows = Analytic::query()
            ->selectRaw('`key` as event_key, COUNT(*) as total')
            ->groupBy('event_key')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        return [
            'datasets' => [
                [
                    'data' => $rows->pluck('total')->all(),
                    'backgroundColor' => ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6'],
                ],
            ],
            'labels' => $rows->pluck('event_key')->map(fn ($key) => Analytic::label($key))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
