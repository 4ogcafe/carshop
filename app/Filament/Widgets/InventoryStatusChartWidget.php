<?php

namespace App\Filament\Widgets;

use App\Models\CarListing;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Database\Eloquent\Builder;

class InventoryStatusChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = '在庫ステータス内訳';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $filters = $this->filters ?? [];

        $base = CarListing::query()
            ->whereNull('archived_at')
            ->when(filled($filters['make'] ?? null), fn (Builder $q) => $q->where('make', $filters['make']))
            ->when(filled($filters['bodyType'] ?? null), fn (Builder $q) => $q->where('body_type', $filters['bodyType']));

        $available = (clone $base)->where('status', 'available')->count();
        $reserved  = (clone $base)->where('status', 'reserved')->count();
        $sold      = (clone $base)->where('status', 'sold')->count();

        return [
            'datasets' => [
                [
                    'data' => [$available, $reserved, $sold],
                    'backgroundColor' => ['#023080', '#f59e0b', '#dc2626'],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => ['在庫あり', '商談中', '売約済'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
            'cutout' => '68%',
        ];
    }
}
