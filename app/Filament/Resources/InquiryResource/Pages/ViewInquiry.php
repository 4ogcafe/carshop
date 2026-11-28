<?php

namespace App\Filament\Resources\InquiryResource\Pages;

use App\Filament\Resources\InquiryResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components;

class ViewInquiry extends ViewRecord
{
    protected static string $resource = InquiryResource::class;

    protected function afterMount(): void
    {
        $this->record->update(['read' => true]);
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Components\Section::make('車両情報')->schema([
                Components\TextEntry::make('carListing.make')->label('メーカー'),
                Components\TextEntry::make('carListing.model')->label('モデル'),
                Components\TextEntry::make('carListing.year')->label('年式'),
            ])->columns(3),
            Components\Section::make('お客様情報')->schema([
                Components\TextEntry::make('full_name')->label('お名前'),
                Components\TextEntry::make('phone')->label('電話番号'),
                Components\TextEntry::make('email')->label('メールアドレス'),
                Components\TextEntry::make('preferred_contact')->label('ご希望連絡方法'),
                Components\TextEntry::make('preferred_viewing_date')->label('ご希望来店日'),
            ])->columns(2),
            Components\Section::make('メッセージ')->schema([
                Components\TextEntry::make('message')->label('')->columnSpanFull(),
            ]),
        ]);
    }
}
