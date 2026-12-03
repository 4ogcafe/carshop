<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Dashboard;
use App\Http\Middleware\SecurityHeaders;
use App\Filament\Resources\CarListingResource;
use App\Filament\Widgets\DealershipStatsWidget;
use App\Filament\Widgets\InventoryStatusChartWidget;
use App\Filament\Widgets\LatestInquiriesWidget;
use App\Filament\Widgets\MakeBreakdownChartWidget;
use App\Filament\Widgets\MonthlySalesChartWidget;
use App\Filament\Widgets\SalesReportTableWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(EditProfile::class, isSimple: false)
            ->brandName('バクリモーター 管理')
            ->favicon(asset('favicon-32.png'))
            ->colors([
                'primary' => Color::Blue,
                'gray'    => Color::Slate,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                DealershipStatsWidget::class,
                MonthlySalesChartWidget::class,
                InventoryStatusChartWidget::class,
                MakeBreakdownChartWidget::class,
                SalesReportTableWidget::class,
                LatestInquiriesWidget::class,
            ])
            ->navigationGroups([
                NavigationGroup::make('在庫管理'),
                NavigationGroup::make('コンテンツ'),
                NavigationGroup::make('設定'),
            ])
            ->navigationItems([
                NavigationItem::make('車両を登録')
                    ->group('在庫管理')
                    ->icon('heroicon-o-plus-circle')
                    ->sort(2)
                    ->url(fn (): string => CarListingResource::getUrl('create'))
                    ->isActiveWhen(fn (): bool => request()->routeIs('filament.admin.resources.car-listings.create')),
                NavigationItem::make('プロフィール')
                    ->group('設定')
                    ->icon('heroicon-o-user-circle')
                    ->sort(20)
                    ->url(fn (): string => EditProfile::getUrl())
                    ->isActiveWhen(fn (): bool => request()->routeIs(EditProfile::getRouteName())),
            ])
            ->middleware([
                SecurityHeaders::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
