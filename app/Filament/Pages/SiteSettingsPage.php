<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class SiteSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'サイト設定';
    protected static ?string $title = 'サイト設定';
    protected static ?string $navigationGroup = '設定';
    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.site-settings-page';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::asArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('連絡先情報')->schema([
                    TextInput::make('notification_email')
                        ->label('通知メール')
                        ->email()
                        ->placeholder('info@example.com')
                        ->helperText('お問い合わせ、連絡フォーム、入荷通知をこのアドレスに送ります。')
                        ->columnSpanFull(),
                    TextInput::make('phone')
                        ->label('電話番号')
                        ->tel()
                        ->placeholder('例: 06-1234-5678'),
                    TextInput::make('line_id')
                        ->label('LINE ID')
                        ->placeholder('例: @bakurimotor'),
                    Textarea::make('address')
                        ->label('店舗住所')
                        ->rows(2)
                        ->placeholder('例: 大阪府大阪市北区梅田1-1-1')
                        ->columnSpanFull(),
                    TextInput::make('map_url')
                        ->label('GoogleマップURL')
                        ->url()
                        ->placeholder('https://maps.google.com/...')
                        ->helperText('共有リンクか埋め込みURL。空のときは店舗住所から地図を表示します。')
                        ->columnSpanFull(),
                ])->columns(2),

                Section::make('営業時間')->schema([
                    Textarea::make('business_hours')
                        ->label('営業時間')
                        ->rows(3)
                        ->placeholder("月〜土 10:00〜19:00\n日・祝 10:00〜18:00"),
                ]),

                Section::make('トップページ設定')->schema([
                    TextInput::make('hero_headline_ja')
                        ->label('メインキャッチコピー（日本語）')
                        ->placeholder('例: 信頼と実績の中古車専門店'),
                    TextInput::make('hero_headline_en')
                        ->label('メインキャッチコピー（英語）')
                        ->placeholder('例: Your Trusted Used Car Dealer'),
                ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('保存する')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            SiteSetting::set($key, $value);
        }

        // Clear all setting caches
        foreach (array_keys($data) as $key) {
            Cache::forget("site_setting:{$key}");
        }

        Notification::make()
            ->title('設定を保存しました')
            ->success()
            ->send();
    }
}
