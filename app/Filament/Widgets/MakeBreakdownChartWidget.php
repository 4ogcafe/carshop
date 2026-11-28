<?php

namespace App\Filament\Widgets;

use App\Models\CarListing;
use Filament\Widgets\ChartWidget;

class MakeBreakdownChartWidget extends ChartWidget
{
    protected static ?string $heading = 'メーカー別在庫';
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $rows = CarListing::whereNull('archived_at')
            ->where('status', 'available')
            ->selectRaw('make, count(*) as cnt')
            ->groupBy('make')
            ->orderByDesc('cnt')
            ->limit(8)
            ->pluck('cnt', 'make');

        $colors = [
            '#ef4444','#f97316','#eab308','#22c55e',
            '#06b6d4','#3b82f6','#8b5cf6','#ec4899',
        ];

        return [
            'datasets' => [
                [
                    'data' => $rows->values()->toArray(),
                    'backgroundColor' => array_slice($colors, 0, $rows->count()),
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $rows->keys()->map(fn ($make) => CarListing::makeLabel($make))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => [
                'y' => ['beginAtZero' => true, 'ticks' => ['stepSize' => 1]],
            ],
            'indexAxis' => 'y',
        ];
    }
}
