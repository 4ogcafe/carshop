<?php

namespace App\Filament\Widgets;

use App\Models\CarListing;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Database\Eloquent\Builder;

class MakeBreakdownChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'メーカー別在庫';

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $filters = $this->filters ?? [];

        $rows = CarListing::query()
            ->whereNull('archived_at')
            ->when(
                in_array($filters['status'] ?? 'all', ['available', 'reserved', 'sold'], true),
                fn (Builder $q) => $q->where('status', $filters['status']),
                fn (Builder $q) => $q->where('status', 'available'),
            )
            ->when(filled($filters['bodyType'] ?? null), fn (Builder $q) => $q->where('body_type', $filters['bodyType']))
            ->selectRaw('make, count(*) as cnt')
            ->groupBy('make')
            ->orderByDesc('cnt')
            ->limit(8)
            ->pluck('cnt', 'make');

        $colors = [
            '#023080', '#1d4ed8', '#2563eb', '#0ea5e9',
            '#10b981', '#f59e0b', '#f97316', '#64748b',
        ];

        return [
            'datasets' => [
                [
                    'data' => $rows->values()->toArray(),
                    'backgroundColor' => array_slice($colors, 0, $rows->count()),
                    'borderRadius' => 4,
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
                'x' => ['beginAtZero' => true, 'ticks' => ['stepSize' => 1]],
            ],
            'indexAxis' => 'y',
        ];
    }
}
