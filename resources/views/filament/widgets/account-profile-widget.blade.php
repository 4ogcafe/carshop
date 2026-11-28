<x-filament-widgets::widget>
    <x-filament::section
        heading="アカウント"
        description="プロフィールとパスワードをここから更新できます。"
        icon="heroicon-o-user-circle"
    >
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-base font-semibold text-gray-950 dark:text-white">
                    {{ $name }}
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $email }}
                </p>
            </div>

            <x-filament::button
                :href="$profileUrl"
                tag="a"
                icon="heroicon-o-pencil-square"
            >
                プロフィールとパスワードを更新
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
