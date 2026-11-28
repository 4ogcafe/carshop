<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('view')
                ->label('掲載ページを見る')
                ->url(fn () => route('pages.show', ['locale' => 'ja', 'page' => $this->record->slug]))
                ->openUrlInNewTab()
                ->visible(fn () => $this->record->published),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'ページを更新しました';
    }
}
