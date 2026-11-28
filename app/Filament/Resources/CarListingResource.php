<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarListingResource\Pages;
use App\Models\CarListing;
use App\Services\TranslateService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class CarListingResource extends Resource
{
    protected static ?string $model = CarListing::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = '車両管理';
    protected static ?string $modelLabel = '車両';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = '在庫管理';

    public static function form(Form $form): Form
    {
        $editing = $form->getLivewire() instanceof EditRecord;

        return $form
            ->columns(1)
            ->schema([
                Forms\Components\Wizard::make([
                    Forms\Components\Wizard\Step::make('車両情報')
                        ->description('メーカーと車種')
                        ->icon('heroicon-o-truck')
                        ->columns(2)
                        ->schema([
                            Forms\Components\Select::make('make')
                                ->label('メーカー')
                                ->options(CarListing::makeOptions())
                                ->required()
                                ->searchable()
                                ->live()
                                ->native(false),
                            Forms\Components\TextInput::make('model')
                                ->label('モデル')
                                ->placeholder('例: プリウス')
                                ->required()
                                ->maxLength(255)
                                ->helperText(fn (Get $get): ?string => ($suggestions = CarListing::modelSuggestions($get('make')))
                                    ? '例: '.implode('、', array_slice($suggestions, 0, 6))
                                    : 'メーカーを選ぶと車種の例が表示されます'),
                            Forms\Components\TextInput::make('year')
                                ->label('年式')
                                ->numeric()
                                ->minValue(1990)
                                ->maxValue((int) date('Y') + 1)
                                ->required()
                                ->suffix('年'),
                            Forms\Components\Select::make('body_type')
                                ->label('ボディタイプ')
                                ->options(CarListing::bodyTypeOptions())
                                ->required()
                                ->searchable()
                                ->native(false),
                            Forms\Components\TextInput::make('body_color')
                                ->label('ボディカラー')
                                ->placeholder('例: パールホワイト')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\Select::make('condition_grade')
                                ->label('評価点')
                                ->options(function (?CarListing $record = null): array {
                                    $options = CarListing::conditionGradeOptions();

                                    if ($record?->condition_grade && ! array_key_exists($record->condition_grade, $options)) {
                                        $options[$record->condition_grade] = $record->condition_grade;
                                    }

                                    return $options;
                                })
                                ->native(false)
                                ->placeholder('未設定'),
                        ]),
                    Forms\Components\Wizard\Step::make('価格と状態')
                        ->description('走行距離、価格、車検')
                        ->icon('heroicon-o-banknotes')
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('mileage')
                                ->label('走行距離')
                                ->numeric()
                                ->minValue(0)
                                ->required()
                                ->suffix('km'),
                            Forms\Components\TextInput::make('price')
                                ->label('車両本体価格（税込）')
                                ->numeric()
                                ->minValue(0)
                                ->required()
                                ->prefix('¥')
                                ->helperText('サイトに表示する本体価格です。諸費用は含みません。'),
                            Forms\Components\Select::make('fuel_type')
                                ->label('燃料')
                                ->options(CarListing::fuelTypeOptions())
                                ->required()
                                ->native(false),
                            Forms\Components\Select::make('transmission')
                                ->label('ミッション')
                                ->options(CarListing::transmissionOptions())
                                ->required()
                                ->native(false),
                            Forms\Components\DatePicker::make('inspection_expiry')
                                ->label('車検満了日')
                                ->native(false)
                                ->displayFormat('Y年m月d日')
                                ->helperText('車検がない場合は空欄のままにしてください。'),
                        ]),
                    Forms\Components\Wizard\Step::make('写真と説明')
                        ->description('写真、履歴、紹介文')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            Forms\Components\View::make('filament.forms.car-camera'),
                            Forms\Components\FileUpload::make('photos')
                                ->label('写真')
                                ->disk('public')
                                ->helperText('「カメラで撮影」でその場の写真を追加できます。最大20枚。先頭の写真がカバー画像になります。')
                                ->multiple()
                                ->maxFiles(20)
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatios([null, '4:3', '16:9', '1:1'])
                                ->panelLayout('grid')
                                ->appendFiles()
                                ->reorderable()
                                ->imageResizeMode('contain')
                                ->imageResizeTargetWidth('1600')
                                ->imageResizeTargetHeight('1200')
                                ->directory('cars')
                                ->extraAttributes(['data-camera-target' => 'car-photos'])
                                ->columnSpanFull(),
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\FileUpload::make('vehicle_history_pdf')
                                    ->label('車両履歴（PDF）')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->disk('local')
                                    ->directory('car-pdfs')
                                    ->visibility('private')
                                    ->maxSize(10240),
                                Forms\Components\TextInput::make('video_url')
                                    ->label('YouTube動画URL')
                                    ->url()
                                    ->placeholder('https://www.youtube.com/watch?v=...')
                                    ->maxLength(255),
                            ]),
                            Forms\Components\Textarea::make('description_ja')
                                ->label('説明文（日本語）')
                                ->rows(6)
                                ->required()
                                ->live(onBlur: true)
                                ->hintAction(
                                    Forms\Components\Actions\Action::make('draftDescription')
                                        ->label('スペックから下書き')
                                        ->icon('heroicon-m-sparkles')
                                        ->action(function (Get $get, Set $set): void {
                                            $draft = CarListing::draftDescription($get());
                                            $set('description_ja', $draft);
                                            static::fillEnglishDescription($draft, $set);
                                        })
                                )
                                ->afterStateUpdated(function ($state, Set $set): void {
                                    if (filled($state)) {
                                        static::fillEnglishDescription($state, $set);
                                    }
                                }),
                            Forms\Components\Textarea::make('description_en')
                                ->label('説明文（英語）')
                                ->helperText('日本語の説明を離れると自動翻訳されます。必要なら手直しできます。')
                                ->rows(6),
                        ]),
                    Forms\Components\Wizard\Step::make('公開')
                        ->description('在庫状態と掲載先')
                        ->icon('heroicon-o-globe-alt')
                        ->schema([
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\Select::make('status')
                                    ->label('在庫ステータス')
                                    ->options(CarListing::statusOptions())
                                    ->required()
                                    ->default('available')
                                    ->native(false)
                                    ->live(),
                                Forms\Components\Toggle::make('published')
                                    ->label('サイトに公開する')
                                    ->helperText(fn (): string => auth()->user()?->isManager()
                                        ? 'オフの間は下書きです。公開ページには出ません。'
                                        : '公開は管理者だけが設定できます。登録後は下書きになります。')
                                    ->default(false)
                                    ->disabled(fn (): bool => ! auth()->user()?->isManager())
                                    ->live(),
                                Forms\Components\Toggle::make('is_featured')
                                    ->label('新着ピックアップ')
                                    ->helperText('トップページの新着枠に表示します。')
                                    ->default(false)
                                    ->disabled(fn (): bool => ! auth()->user()?->isManager()),
                                Forms\Components\Toggle::make('is_popular')
                                    ->label('人気ピックアップ')
                                    ->helperText('トップページの人気枠に表示します。')
                                    ->default(false)
                                    ->disabled(fn (): bool => ! auth()->user()?->isManager()),
                            ]),
                            Forms\Components\Placeholder::make('listing_preview')
                                ->label('掲載イメージ')
                                ->content(fn (Get $get): HtmlString => static::listingPreview($get)),
                        ]),
                ])
                    ->skippable($editing)
                    ->nextAction(fn (Forms\Components\Actions\Action $action) => $action->label('次へ')->icon('heroicon-m-arrow-right'))
                    ->previousAction(fn (Forms\Components\Actions\Action $action) => $action->label('戻る'))
                    ->contained(false)
                    ->columnSpanFull(),
            ]);
    }

    public static function finalizeListingData(array $data): array
    {
        if (! auth()->user()?->isManager()) {
            $data['published'] = false;
            $data['is_featured'] = false;
            $data['is_popular'] = false;
        }

        if (($data['status'] ?? null) === 'sold') {
            $data['sold_at'] = $data['sold_at'] ?? now();
        } else {
            $data['sold_at'] = null;
        }

        return $data;
    }

    protected static function fillEnglishDescription(string $japanese, Set $set): void
    {
        try {
            $set('description_en', app(TranslateService::class)->translate($japanese, 'en'));
        } catch (\Throwable) {
            Notification::make()
                ->title('英語の自動翻訳をスキップしました')
                ->body('日本語の説明はそのまま保存できます。英語欄はあとから手入力できます。')
                ->warning()
                ->send();
        }
    }

    protected static function listingPreview(Get $get): HtmlString
    {
        $make = e(CarListing::makeLabel($get('make')) ?: 'メーカー');
        $model = e($get('model') ?: 'モデル');
        $year = e($get('year') ?: '----');
        $price = is_numeric($get('price')) ? '¥'.number_format((int) $get('price')) : '価格未設定';
        $mileage = is_numeric($get('mileage')) ? number_format((int) $get('mileage')).' km' : '走行距離未設定';
        $fuel = e(CarListing::fuelTypeOptions()[$get('fuel_type')] ?? '燃料未設定');
        $transmission = e(CarListing::transmissionOptions()[$get('transmission')] ?? 'ミッション未設定');
        $body = e(CarListing::bodyTypeOptions()[$get('body_type')] ?? ($get('body_type') ?: 'ボディ未設定'));
        $color = e($get('body_color') ?: '色未設定');
        $status = e(CarListing::statusOptions()[$get('status')] ?? '在庫あり');
        $published = $get('published') ? '公開' : '下書き';
        $photoCount = is_array($get('photos')) ? count(array_filter($get('photos'))) : 0;

        return new HtmlString(<<<HTML
            <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{$year}年式 · {$body}</p>
                        <p class="mt-1 text-lg font-bold text-gray-950 dark:text-white">{$make} {$model}</p>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{$mileage} · {$fuel} · {$transmission} · {$color}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-black text-primary-600">{$price}</p>
                        <p class="mt-1 text-xs text-gray-500">{$status} · {$published} · 写真 {$photoCount}枚</p>
                    </div>
                </div>
            </div>
        HTML);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photos')
                    ->label('')
                    ->disk('public')
                    ->getStateUsing(fn ($record) => $record->photos[0] ?? null)
                    ->circular(false)
                    ->width(80)
                    ->height(60),
                Tables\Columns\TextColumn::make('make')
                    ->label('メーカー')
                    ->formatStateUsing(fn (?string $state): string => CarListing::makeLabel($state))
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('model')
                    ->label('モデル')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('year')
                    ->label('年式')
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('価格')
                    ->money('JPY')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('ステータス')
                    ->colors([
                        'success' => 'available',
                        'warning' => 'reserved',
                        'danger' => 'sold',
                    ])
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'available' => '在庫あり',
                        'reserved' => '商談中',
                        'sold' => '売約済',
                        default => $state,
                    }),
                Tables\Columns\IconColumn::make('published')
                    ->label('公開')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('新着')
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus'),
                Tables\Columns\IconColumn::make('is_popular')
                    ->label('人気')
                    ->boolean()
                    ->trueIcon('heroicon-o-fire')
                    ->falseIcon('heroicon-o-minus'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('更新日')
                    ->dateTime('Y/m/d')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('ステータス')
                    ->options([
                        'available' => '在庫あり',
                        'reserved' => '商談中',
                        'sold' => '売約済',
                    ]),
                Tables\Filters\TernaryFilter::make('published')
                    ->label('公開状態'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('mark_sold')
                    ->label(fn ($record) => $record->status === 'sold' ? '在庫に戻す' : '売約済')
                    ->icon(fn ($record) => $record->status === 'sold' ? 'heroicon-o-arrow-uturn-left' : 'heroicon-o-x-circle')
                    ->color(fn ($record) => $record->status === 'sold' ? 'gray' : 'danger')
                    ->action(function ($record) {
                        if ($record->status === 'sold') {
                            $record->update(['status' => 'available', 'sold_at' => null]);
                            return;
                        }

                        $record->update([
                            'status' => 'sold',
                            'sold_at' => $record->sold_at ?? now(),
                        ]);
                    }),
                Tables\Actions\Action::make('toggle_publish')
                    ->label(fn ($record) => $record->published ? '非公開' : '公開')
                    ->icon(fn ($record) => $record->published ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->visible(fn () => auth()->user()->isManager())
                    ->action(fn ($record) => $record->update(['published' => !$record->published])),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()->isManager()),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereNull('archived_at');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCarListings::route('/'),
            'create' => Pages\CreateCarListing::route('/create'),
            'edit' => Pages\EditCarListing::route('/{record}/edit'),
        ];
    }
}
