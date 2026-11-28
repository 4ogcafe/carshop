<?php

namespace App\Filament\Widgets;

use App\Models\CarListing;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentCarsWidget extends BaseWidget
{
    protected static ?string $heading = '最新登録車両';
    protected static ?int $sort = 4;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(CarListing::whereNull('archived_at')->latest()->limit(8))
            ->columns([
                Tables\Columns\ImageColumn::make('photos')
                    ->label('')
                    ->disk('public')
                    ->getStateUsing(fn ($record) => $record->photos[0] ?? null)
                    ->width(72)
                    ->height(54)
                    ->defaultImageUrl(fn () => null),
                Tables\Columns\TextColumn::make('make')
                    ->label('メーカー')
                    ->formatStateUsing(fn (?string $state): string => CarListing::makeLabel($state))
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('model')
                    ->label('モデル'),
                Tables\Columns\TextColumn::make('year')
                    ->label('年式')
                    ->suffix('年'),
                Tables\Columns\TextColumn::make('price')
                    ->label('価格')
                    ->money('JPY'),
                Tables\Columns\TextColumn::make('mileage')
                    ->label('走行距離')
                    ->formatStateUsing(fn ($state) => number_format($state) . ' km'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('ステータス')
                    ->colors([
                        'success' => 'available',
                        'warning' => 'reserved',
                        'danger'  => 'sold',
                    ])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'available' => '在庫あり',
                        'reserved'  => '商談中',
                        'sold'      => '売約済',
                        default     => $state,
                    }),
                Tables\Columns\IconColumn::make('published')
                    ->label('公開')
                    ->boolean(),
                Tables\Columns\TextColumn::make('views')
                    ->label('閲覧')
                    ->sortable()
                    ->alignEnd(),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('編集')
                    ->icon('heroicon-o-pencil')
                    ->url(fn (CarListing $r) => route('filament.admin.resources.car-listings.edit', $r)),
            ])
            ->paginated(false);
    }
}
