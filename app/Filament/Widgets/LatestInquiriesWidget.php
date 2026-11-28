<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestInquiriesWidget extends BaseWidget
{
    protected static ?string $heading = '最新の問い合わせ';
    protected static ?int $sort = 5;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Inquiry::query()->latest()->limit(10))
            ->columns([
                Tables\Columns\IconColumn::make('read')
                    ->label('')
                    ->boolean()
                    ->trueIcon('heroicon-o-envelope-open')
                    ->falseIcon('heroicon-o-envelope')
                    ->trueColor('gray')
                    ->falseColor('warning')
                    ->width(40),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('お名前')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('carListing.make')
                    ->label('メーカー'),
                Tables\Columns\TextColumn::make('carListing.model')
                    ->label('モデル'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('電話番号')
                    ->copyable(),
                Tables\Columns\TextColumn::make('preferred_contact')
                    ->label('連絡方法')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'phone' => 'success',
                        'line'  => 'info',
                        'email' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match($state) {
                        'phone' => '電話',
                        'line'  => 'LINE',
                        'email' => 'メール',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('受信日時')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('詳細')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Inquiry $r) => route('filament.admin.resources.inquiries.view', $r))
                    ->action(fn (Inquiry $r) => $r->update(['read' => true])),
            ])
            ->paginated(false);
    }
}
