<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Services\MailConfigService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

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
        $settings = SiteSetting::asArray();

        $this->form->fill(array_merge([
            'notification_email' => config('bakuri.inquiry_email') ?: 'bakurimotor@gmail.com',
            'carsensor_url' => 'https://www.carsensor.net/shop/tochigi/329057001/#contents',
            'smtp_enabled' => false,
            'smtp_host' => config('mail.mailers.smtp.host') ?: 'smtp.hostinger.com',
            'smtp_port' => (string) (config('mail.mailers.smtp.port') ?: 465),
            'smtp_scheme' => config('mail.mailers.smtp.scheme') ?: 'smtps',
            'smtp_username' => config('mail.mailers.smtp.username') ?: 'info@bakurimotor.jp',
            'smtp_from_address' => config('mail.from.address') ?: 'info@bakurimotor.jp',
            'smtp_from_name' => config('mail.from.name') ?: config('app.name', 'Bakuri Motor'),
        ], $settings, [
            'smtp_enabled' => ($settings['smtp_enabled'] ?? '0') === '1',
            'smtp_password' => '',
        ]));
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('fixHeroBg')
                ->label('ヒーロー背景を修復')
                ->icon('heroicon-o-wrench-screwdriver')
                ->color('warning')
                ->visible(fn () => SiteSetting::where('key', 'hero_background_image')
                    ->where('value', 'hero/l1scQV9Wrx2pWkbdOiCcw7pzzSNWLdsK1RtgbKze.webp')
                    ->exists())
                ->requiresConfirmation()
                ->modalHeading('ヒーロー背景画像を修復')
                ->modalDescription('DBに記録されているパスが存在しないファイルを指しています。既存の画像ファイルへのパスに修正します。')
                ->action(function (): void {
                    SiteSetting::set('hero_background_image', 'hero/UmM6Mejd8264Nj8A7y6fSEkEVrGnemEyuVncyFaG.webp');
                    Notification::make()->title('ヒーロー背景を修復しました')->success()->send();
                }),
            Action::make('sendTestMail')
                ->label('テストメール送信')
                ->icon('heroicon-o-paper-airplane')
                ->color('gray')
                ->form([
                    TextInput::make('test_email')
                        ->label('送信先メールアドレス')
                        ->email()
                        ->required()
                        ->default(fn () => SiteSetting::get('notification_email') ?: auth()->user()?->email),
                ])
                ->action(function (array $data): void {
                    MailConfigService::apply();

                    try {
                        Mail::raw(
                            "Bakuri Motor の SMTP テストメールです。\nこのメールが届いていれば、通知メール送信は正常に設定されています。",
                            function ($message) use ($data): void {
                                $message->to($data['test_email'])
                                    ->subject('【Bakuri Motor】SMTPテストメール');
                            }
                        );

                        Notification::make()
                            ->title('テストメールを送信しました')
                            ->body($data['test_email'].' 宛てに送信しました。')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('テストメール送信に失敗しました')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('連絡先情報')->schema([
                    TextInput::make('notification_email')
                        ->label('通知メール')
                        ->email()
                        ->placeholder('info@bakurimotor.jp')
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
                    TextInput::make('carsensor_url')
                        ->label('カーセンサー店舗URL')
                        ->url()
                        ->placeholder('https://www.carsensor.net/shop/tochigi/329057001/#contents')
                        ->helperText('車両詳細ページのシェア欄およびSEO構造化データに表示されます。')
                        ->columnSpanFull(),
                ])->columns(2),

                Section::make('SMTPメール送信設定')
                    ->description('お問い合わせや入荷通知の送信に使うSMTP設定です（Hostinger推奨: smtp.hostinger.com / ポート 465 / SSL）。')
                    ->schema([
                        Toggle::make('smtp_enabled')
                            ->label('管理画面のSMTP設定を使用する')
                            ->helperText('有効にすると下の設定でメールを送信します。無効時は .env の設定を使用します。')
                            ->columnSpanFull(),
                        TextInput::make('smtp_host')
                            ->label('SMTPホスト')
                            ->placeholder('smtp.hostinger.com'),
                        TextInput::make('smtp_port')
                            ->label('SMTPポート')
                            ->numeric()
                            ->placeholder('465'),
                        Select::make('smtp_scheme')
                            ->label('暗号化方式')
                            ->options([
                                'smtps' => 'SSL / TLS（ポート 465・Hostinger推奨）',
                                'smtp' => 'STARTTLS（ポート 587）',
                            ])
                            ->default('smtps'),
                        TextInput::make('smtp_username')
                            ->label('SMTPユーザー名（メールアドレス）')
                            ->placeholder('info@bakurimotor.jp'),
                        TextInput::make('smtp_password')
                            ->label('SMTPパスワード')
                            ->password()
                            ->revealable()
                            ->helperText(fn () => filled(SiteSetting::where('key', 'smtp_password_encrypted')->value('value'))
                                ? 'パスワードは暗号化して保存済みです。変更する場合のみ入力してください。'
                                : 'メールアカウントのパスワードを入力してください（暗号化して保存されます）。'),
                        TextInput::make('smtp_from_address')
                            ->label('送信元メールアドレス (From)')
                            ->email()
                            ->placeholder('info@bakurimotor.jp'),
                        TextInput::make('smtp_from_name')
                            ->label('送信元名 (From Name)')
                            ->placeholder('Bakuri Motor'),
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
                        ->placeholder('例: 在庫車両一覧'),
                    TextInput::make('hero_headline_en')
                        ->label('メインキャッチコピー（英語）')
                        ->placeholder('例: Our Stock List'),
                    TextInput::make('hero_subtitle_ja')
                        ->label('サブコピー（日本語）')
                        ->placeholder('例: 厳選した優良中古車を豊富に取り揃えています。'),
                    TextInput::make('hero_subtitle_en')
                        ->label('サブコピー（英語）')
                        ->placeholder('例: Choose from a wide range of quality used cars.'),
                    FileUpload::make('hero_background_image')
                        ->label('ヒーロー背景画像')
                        ->disk('public')
                        ->directory('hero')
                        ->image()
                        ->imageEditor()
                        ->maxSize(5120)
                        ->helperText('トップページのヒーローセクションの背景に表示されます。未設定の場合はダークネイビー背景になります（推奨: 1920×1080px 以上）。')
                        ->columnSpanFull(),
                    FileUpload::make('hero_corner_image')
                        ->label('ヒーロー右上画像')
                        ->disk('public')
                        ->directory('hero')
                        ->image()
                        ->imageEditor()
                        ->maxSize(5120)
                        ->helperText('トップページのヒーローセクション右上に表示される画像（ロゴやバナーなど）。未設定の場合は非表示になります。')
                        ->columnSpanFull(),
                    FileUpload::make('hero_brand_logo')
                        ->label('ヒーロー左上ブランドロゴ')
                        ->disk('public')
                        ->directory('hero')
                        ->image()
                        ->imageEditor()
                        ->maxSize(5120)
                        ->helperText('未設定の場合はデフォルトの Bakuri Motor ロゴが表示されます。')
                        ->columnSpanFull(),
                ])->columns(2),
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
        $imageKeys = ['hero_background_image', 'hero_corner_image', 'hero_brand_logo'];
        $previousImages = SiteSetting::whereIn('key', $imageKeys)->pluck('value', 'key');
        $data = $this->form->getState();

        $plainSmtpPassword = $data['smtp_password'] ?? null;
        unset($data['smtp_password']);

        if (array_key_exists('smtp_enabled', $data)) {
            $data['smtp_enabled'] = $data['smtp_enabled'] ? '1' : '0';
        }

        foreach ($data as $key => $value) {
            if (in_array($key, $imageKeys, true) && ($value === null || $value === '')) {
                continue;
            }
            SiteSetting::set($key, $value);
        }

        if (is_string($plainSmtpPassword) && $plainSmtpPassword !== '') {
            SiteSetting::set('smtp_password_encrypted', Crypt::encryptString($plainSmtpPassword));
        }

        foreach ($imageKeys as $imageKey) {
            $previousImage = $previousImages[$imageKey] ?? null;
            $nextImage = $data[$imageKey] ?? null;

            if (
                is_string($previousImage)
                && $previousImage !== ''
                && is_string($nextImage)
                && $nextImage !== ''
                && $previousImage !== $nextImage
                && Storage::disk('public')->exists($previousImage)
            ) {
                Storage::disk('public')->delete($previousImage);
            }
        }

        // Clear all setting caches
        foreach (array_merge(array_keys($data), ['smtp_password_encrypted']) as $key) {
            Cache::forget("site_setting:{$key}");
        }

        MailConfigService::apply();

        Notification::make()
            ->title('設定を保存しました')
            ->success()
            ->send();
    }
}
