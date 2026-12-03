<?php

namespace App\Filament\Widgets;

use App\Services\SalesReportService;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class MonthlySalesChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = '月別成約推移（直近6ヶ月）';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $trend = SalesReportService::monthlySalesTrend($this->filters ?? [], 6);

        return [
            'datasets' => [
                [
                    'label'           => '売上金額（万円）',
                    'data'            => $trend['revenues'],
                    'backgroundColor' => 'rgba(2, 48, 128, 0.85)',
                    'borderColor'     => 'rgba(2, 48, 128, 1)',
                    'borderRadius'    => 6,
                    'yAxisID'         => 'y',
                ],
                [
                    'label'           => '成約台数（台）',
                    'data'            => $trend['counts'],
                    'type'            => 'line',
                    'borderColor'     => '#16a34a',
                    'backgroundColor' => 'rgba(22, 163, 74, 0.15)',
                    'tension'         => 0.35,
                    'yAxisID'         => 'y1',
                ],
            ],
            'labels' => $trend['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'position'    => 'left',
                    'title'       => ['display' => true, 'text' => '万円'],
                ],
                'y1' => [
                    'beginAtZero' => true,
                    'position'    => 'right',
                    'grid'        => ['drawOnChartArea' => false],
                    'ticks'       => ['stepSize' => 1],
                    'title'       => ['display' => true, 'text' => '台'],
                ],
            ],
        ];
    }
}
