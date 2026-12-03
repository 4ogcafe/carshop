<?php

namespace App\Filament\Widgets;

use App\Services\SalesReportService;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DealershipStatsWidget extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $summary = SalesReportService::summary($this->filters ?? []);

        return [
            Stat::make('売上合計（'.$summary['periodLabel'].'）', '¥'.number_format($summary['salesRevenue']))
                ->description("成約 {$summary['soldCount']}台 ・ 平均 ¥".number_format($summary['avgSalePrice']))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('販売中の在庫', $summary['availableCount'].' 台')
                ->description('在庫総額 ¥'.number_format($summary['availableValue'])." ・ 商談中 {$summary['reservedCount']}台")
                ->descriptionIcon('heroicon-m-truck')
                ->color('primary'),

            Stat::make('未読お問い合わせ', $summary['unreadInquiries'].' 件')
                ->description("本日 {$summary['inquiriesToday']}件 ・ 今週 {$summary['inquiriesWeek']}件")
                ->descriptionIcon('heroicon-m-envelope')
                ->color($summary['unreadInquiries'] > 0 ? 'warning' : 'success'),

            Stat::make('総ページ閲覧数', number_format($summary['totalViews']).' PV')
                ->description("公開中の車両 {$summary['totalPublished']}台")
                ->descriptionIcon('heroicon-m-eye')
                ->color('info'),

            Stat::make('車検切れ間近', $summary['inspectionSoon'].' 台')
                ->description('3ヶ月以内に車検満了')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($summary['inspectionSoon'] > 0 ? 'danger' : 'success'),

            Stat::make('自動削除予定（30日以内）', $summary['expiringSoldSoon'].' 台')
                ->description('売約から60日以上経過した車両')
                ->descriptionIcon('heroicon-m-clock')
                ->color($summary['expiringSoldSoon'] > 0 ? 'warning' : 'gray'),
        ];
    }
}
