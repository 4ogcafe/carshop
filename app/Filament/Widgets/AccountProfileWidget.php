<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\Auth\EditProfile;
use Filament\Widgets\Widget;

class AccountProfileWidget extends Widget
{
    protected static ?int $sort = 0;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    protected static string $view = 'filament.widgets.account-profile-widget';

    protected function getViewData(): array
    {
        $user = filament()->auth()->user();

        return [
            'name' => $user?->name,
            'email' => $user?->email,
            'profileUrl' => EditProfile::getUrl(),
        ];
    }
}
