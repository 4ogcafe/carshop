<?php

namespace App\Filament\Widgets;

use App\Models\CarListing;
use Filament\Widgets\ChartWidget;

class InventoryStatusChartWidget extends ChartWidget
{
    protected static ?string $heading = '在庫ステータス内訳';
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $available = CarListing::whereNull('archived_at')->where('status', 'available')->count();
        $reserved  = CarListing::whereNull('archived_at')->where('status', 'reserved')->count();
        $sold      = CarListing::whereNull('archived_at')->where('status', 'sold')->count();

        return [
            'datasets' => [
                [
                    'data' => [$available, $reserved, $sold],
                    'backgroundColor' => ['#3b82f6', '#f59e0b', '#6b7280'],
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
            'cutout' => '70%',
        ];
    }
}
