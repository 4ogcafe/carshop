<?php

namespace App\Filament\Widgets;

use App\Models\CarListing;
use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DealershipStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $available = CarListing::where('status', 'available')->whereNull('archived_at')->where('published', true)->count();
        $reserved  = CarListing::where('status', 'reserved')->whereNull('archived_at')->count();
        $sold      = CarListing::where('status', 'sold')->whereNull('archived_at')
            ->where('sold_at', '>=', now()->startOfMonth())->count();

        $inquiriesToday  = Inquiry::whereDate('created_at', today())->count();
        $inquiriesWeek   = Inquiry::where('created_at', '>=', now()->startOfWeek())->count();
        $unreadInquiries = Inquiry::where('read', false)->count();

        $totalViews   = CarListing::sum('views');
        $totalListed  = CarListing::whereNull('archived_at')->where('published', true)->count();

        $inspectionSoon = CarListing::where('status', 'available')
            ->whereNull('archived_at')
            ->whereNotNull('inspection_expiry')
            ->whereBetween('inspection_expiry', [now(), now()->addMonths(3)])
            ->count();

        return [
            Stat::make('公開中の在庫', $available . ' 台')
                ->description("商談中 {$reserved}台　　今月売約 {$sold}台")
                ->descriptionIcon('heroicon-m-truck')
                ->color('primary'),

            Stat::make('未読問い合わせ', $unreadInquiries . ' 件')
                ->description("本日 {$inquiriesToday}件　　今週 {$inquiriesWeek}件")
                ->descriptionIcon('heroicon-m-envelope')
                ->color($unreadInquiries > 0 ? 'warning' : 'success'),

            Stat::make('総ページ閲覧数', number_format($totalViews) . ' PV')
                ->description("掲載台数 {$totalListed}台")
                ->descriptionIcon('heroicon-m-eye')
                ->color('info'),

            Stat::make('車検切れ間近', $inspectionSoon . ' 台')
                ->description('3ヶ月以内に車検満了')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($inspectionSoon > 0 ? 'danger' : 'success'),
        ];
    }
}
