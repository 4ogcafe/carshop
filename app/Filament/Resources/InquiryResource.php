<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages;
use App\Models\Inquiry;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'お問い合わせ';
    protected static ?string $modelLabel = 'お問い合わせ';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = '在庫管理';

    public static function getNavigationBadge(): ?string
    {
        $count = Inquiry::where('read', false)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\IconColumn::make('read')
                    ->label('既読')
                    ->boolean(),
                Tables\Columns\TextColumn::make('carListing.make')
                    ->label('メーカー')
                    ->searchable(),
                Tables\Columns\TextColumn::make('carListing.model')
                    ->label('モデル'),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('お名前')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('電話番号'),
                Tables\Columns\TextColumn::make('email')
                    ->label('メールアドレス'),
                Tables\Columns\TextColumn::make('preferred_contact')
                    ->label('連絡方法')
                    ->badge(),
                Tables\Columns\TextColumn::make('preferred_viewing_date')
                    ->label('希望来店日'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('受付日時')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('mark_read')
                    ->label('既読にする')
                    ->icon('heroicon-o-check')
                    ->visible(fn ($record) => !$record->read)
                    ->action(fn ($record) => $record->update(['read' => true])),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()->isManager()),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInquiries::route('/'),
            'view' => Pages\ViewInquiry::route('/{record}'),
        ];
    }
}
