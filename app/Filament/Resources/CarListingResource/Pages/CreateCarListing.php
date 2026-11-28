<?php

namespace App\Filament\Resources\CarListingResource\Pages;

use App\Filament\Resources\CarListingResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateCarListing extends CreateRecord
{
    protected static string $resource = CarListingResource::class;

    public function getTitle(): string
    {
        return '車両を登録';
    }

    public function getBreadcrumb(): string
    {
        return '登録';
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('車両を登録');
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return parent::getCreateAnotherFormAction()->label('登録して次の車両へ');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return '車両を登録しました';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data = CarListingResource::finalizeListingData($data);
        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
