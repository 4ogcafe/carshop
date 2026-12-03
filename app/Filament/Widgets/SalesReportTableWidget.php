<?php

namespace App\Filament\Widgets;

use App\Models\CarListing;
use App\Services\SalesReportService;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget as BaseWidget;

class SalesReportTableWidget extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = '販売・在庫レポート一覧（絞り込み連動）';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $filters = $this->filters ?? [];
        $queryParams = array_filter([
            'period'    => $filters['period'] ?? 'this_month',
            'startDate' => $filters['startDate'] ?? null,
            'endDate'   => $filters['endDate'] ?? null,
            'status'    => $filters['status'] ?? 'all',
            'make'      => $filters['make'] ?? null,
            'bodyType'  => $filters['bodyType'] ?? null,
        ], fn ($value) => $value !== null && $value !== '');

        return $table
            ->query(fn () => SalesReportService::reportQuery($this->filters ?? []))
            ->headerActions([
                Tables\Actions\Action::make('print_table_report')
                    ->label('レポート印刷')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn (): string => route('admin.sales-report.print', $queryParams))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('export_table_csv')
                    ->label('CSVダウンロード')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn (): string => route('admin.sales-report.export', $queryParams)),
            ])
            ->columns([
                Tables\Columns\ImageColumn::make('photos')
                    ->label('')
                    ->disk('public')
                    ->getStateUsing(fn (CarListing $record) => $record->photos[0] ?? null)
                    ->width(64)
                    ->height(48)
                    ->defaultImageUrl(fn () => null),
                Tables\Columns\TextColumn::make('id')
                    ->label('No.')
                    ->prefix('#')
                    ->sortable(),
                Tables\Columns\TextColumn::make('make')
                    ->label('メーカー / モデル')
                    ->formatStateUsing(fn (?string $state, CarListing $record): string => trim(CarListing::makeLabel($state).' '.$record->model))
                    ->weight('bold')
                    ->searchable(['make', 'model']),
                Tables\Columns\TextColumn::make('year')
                    ->label('年式')
                    ->suffix('年')
                    ->sortable(),
                Tables\Columns\TextColumn::make('mileage')
                    ->label('走行距離')
                    ->formatStateUsing(fn ($state) => number_format((int) $state).' km')
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('本体価格')
                    ->money('JPY')
                    ->weight('bold')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('ステータス')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'available' => 'success',
                        'reserved'  => 'warning',
                        'sold'      => 'danger',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'available' => '在庫あり',
                        'reserved'  => '商談中',
                        'sold'      => '売約済',
                        default     => (string) $state,
                    }),
                Tables\Columns\TextColumn::make('sold_at')
                    ->label('成約日')
                    ->date('Y/m/d')
                    ->placeholder('—')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('登録日')
                    ->date('Y/m/d')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('編集')
                    ->icon('heroicon-o-pencil')
                    ->url(fn (CarListing $r) => route('filament.admin.resources.car-listings.edit', $r)),
            ])
            ->defaultPaginationPageOption(10)
            ->emptyStateHeading('該当する車両はありません')
            ->emptyStateDescription('上部の絞り込み条件（期間・ステータス・メーカー）を変更してお試しください。');
    }
}
