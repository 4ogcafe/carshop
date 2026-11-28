<?php

namespace App\Filament\Resources\CarListingResource\Pages;

use App\Filament\Resources\CarListingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCarListing extends EditRecord
{
    protected static string $resource = CarListingResource::class;

    public function getTitle(): string
    {
        $car = $this->getRecord();

        return "{$car->year} {$car->make} {$car->model}";
    }

    public function getBreadcrumb(): string
    {
        return '編集';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('viewPublic')
                ->label('掲載ページを見る')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn (): string => route('cars.show', ['locale' => 'ja', 'car' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => (bool) $this->getRecord()->published && $this->getRecord()->archived_at === null),
            Actions\DeleteAction::make()
                ->visible(fn (): bool => (bool) auth()->user()?->isManager()),
        ];
    }

    protected function getSaveFormAction(): Actions\Action
    {
        return parent::getSaveFormAction()->label('変更を保存');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return '車両を更新しました';
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return CarListingResource::finalizeListingData($data);
    }
}
