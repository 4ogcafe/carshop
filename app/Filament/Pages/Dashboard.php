<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CarListingResource;
use App\Models\CarListing;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $title = 'ダッシュボード';

    protected static ?string $navigationLabel = 'ダッシュボード';

    public function getColumns(): int | string | array
    {
        return [
            'default' => 1,
            'md'      => 2,
            'xl'      => 2,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create_car')
                ->label('車両を登録')
                ->icon('heroicon-o-plus-circle')
                ->color('primary')
                ->url(fn (): string => CarListingResource::getUrl('create')),

            Action::make('print_report')
                ->label('販売レポート印刷')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn (): string => route('admin.sales-report.print', $this->reportQueryParams()))
                ->openUrlInNewTab(),

            Action::make('export_csv')
                ->label('CSVエクスポート')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(fn (): string => route('admin.sales-report.export', $this->reportQueryParams())),
        ];
    }

    public function filtersForm(Form $form): Form
    {
        return $form->schema([
            Section::make('ダッシュボード・レポート絞り込み')
                ->description('期間・メーカー・ボディタイプ・ステータスを変更すると、KPI・グラフ・販売レポート・印刷/CSVに即時反映されます。')
                ->collapsible()
                ->schema([
                    Select::make('period')
                        ->label('集計期間')
                        ->options([
                            'this_month'   => '今月',
                            'last_month'   => '先月',
                            'last_90_days' => '過去90日間',
                            'this_year'    => '今年',
                            'all'          => '全期間',
                            'custom'       => 'カスタム期間',
                        ])
                        ->default('this_month')
                        ->native(false)
                        ->live(),

                    DatePicker::make('startDate')
                        ->label('開始日')
                        ->native(false)
                        ->displayFormat('Y/m/d')
                        ->visible(fn (Get $get): bool => $get('period') === 'custom'),

                    DatePicker::make('endDate')
                        ->label('終了日')
                        ->native(false)
                        ->displayFormat('Y/m/d')
                        ->visible(fn (Get $get): bool => $get('period') === 'custom'),

                    Select::make('status')
                        ->label('レポート対象ステータス')
                        ->options([
                            'all'       => 'すべて',
                            'sold'      => '売約済のみ',
                            'available' => '在庫ありのみ',
                            'reserved'  => '商談中のみ',
                        ])
                        ->default('all')
                        ->native(false),

                    Select::make('make')
                        ->label('メーカー')
                        ->options(CarListing::makeOptions())
                        ->placeholder('すべてのメーカー')
                        ->searchable()
                        ->native(false),

                    Select::make('bodyType')
                        ->label('ボディタイプ')
                        ->options(CarListing::bodyTypeOptions())
                        ->placeholder('すべてのタイプ')
                        ->searchable()
                        ->native(false),
                ])
                ->columns([
                    'default' => 1,
                    'sm'      => 2,
                    'lg'      => 4,
                ]),
        ]);
    }

    /** @return array<string, mixed> */
    protected function reportQueryParams(): array
    {
        return array_filter([
            'period'    => $this->filters['period'] ?? 'this_month',
            'startDate' => $this->filters['startDate'] ?? null,
            'endDate'   => $this->filters['endDate'] ?? null,
            'status'    => $this->filters['status'] ?? 'all',
            'make'      => $this->filters['make'] ?? null,
            'bodyType'  => $this->filters['bodyType'] ?? null,
        ], fn ($value) => $value !== null && $value !== '');
    }
}
