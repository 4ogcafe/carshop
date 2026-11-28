<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('view')
                ->label('記事を見る')
                ->url(fn () => route('blog.show', ['locale' => 'ja', 'post' => $this->record->slug]))
                ->openUrlInNewTab()
                ->visible(fn () => $this->record->published),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return '記事を更新しました';
    }
}
