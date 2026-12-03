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
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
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
                                    ->live()
                                    ->helperText(fn (Get $get): ?string => $get('status') === 'sold'
                                        ? '⚠ 売約済みに設定すると、90日後にこの車両の詳細・写真・履歴PDFは自動的に完全削除されます。'
                                        : null),
                                Forms\Components\Toggle::make('published')
                                    ->label('サイトに公開する')
                                    ->helperText(fn (): string => auth()->user()?->isManager()
                                        ? 'オンのまま登録すると、在庫一覧とトップページに表示されます。'
                                        : '公開は管理者だけが設定できます。登録後は下書きになります。')
                                    ->default(fn (): bool => (bool) auth()->user()?->isManager())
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
        } elseif (! array_key_exists('published', $data)) {
            $data['published'] = true;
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
                Split::make([
                    Tables\Columns\ImageColumn::make('photos')
                        ->label('')
                        ->disk('public')
                        ->getStateUsing(fn (CarListing $record) => $record->photos[0] ?? null)
                        ->width(128)
                        ->height(96)
                        ->grow(false)
                        ->extraImgAttributes([
                            'class' => 'rounded-xl object-cover ring-1 ring-gray-200 dark:ring-white/10',
                        ]),
                    Stack::make([
                        Tables\Columns\TextColumn::make('model')
                            ->label('車両')
                            ->weight(FontWeight::Bold)
                            ->size('lg')
                            ->searchable(query: function (Builder $query, string $search): Builder {
                                return $query->where(function (Builder $query) use ($search): void {
                                    $query->where('model', 'like', "%{$search}%")
                                        ->orWhere('make', 'like', "%{$search}%");
                                });
                            })
                            ->wrap()
                            ->formatStateUsing(fn (?string $state, CarListing $record): string => trim(CarListing::makeLabel($record->make).' '.$state)),
                        Tables\Columns\TextColumn::make('year')
                            ->label('')
                            ->color('gray')
                            ->formatStateUsing(fn ($state, CarListing $record): string => static::listingMeta($record)),
                        Tables\Columns\TextColumn::make('id')
                            ->label('')
                            ->html()
                            ->formatStateUsing(fn ($state, CarListing $record): string => static::listingFlags($record)),
                    ])->space(1),
                    Stack::make([
                        Tables\Columns\TextColumn::make('price')
                            ->label('価格')
                            ->money('JPY')
                            ->weight(FontWeight::Bold)
                            ->size('lg')
                            ->color('primary')
                            ->alignEnd(),
                        Tables\Columns\TextColumn::make('status')
                            ->label('ステータス')
                            ->badge()
                            ->alignEnd()
                            ->color(fn (?string $state): string => match ($state) {
                                'available' => 'success',
                                'reserved' => 'warning',
                                'sold' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'available' => '在庫あり',
                                'reserved' => '商談中',
                                'sold' => '売約済',
                                default => (string) $state,
                            }),
                    ])->alignment(Alignment::End)->space(2)->grow(false),
                ])->from('md'),
            ])
            ->recordClasses(fn (CarListing $record): ?string => $record->status === 'sold' ? 'opacity-75' : null)
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('ステータス')
                    ->options([
                        'available' => '在庫あり',
                        'reserved' => '商談中',
                        'sold' => '売約済',
                    ]),
                Tables\Filters\TernaryFilter::make('published')
                    ->label('公開状態')
                    ->trueLabel('公開中')
                    ->falseLabel('下書き'),
                Tables\Filters\Filter::make('sort_by')
                    ->label('並び順')
                    ->form([
                        Forms\Components\Select::make('value')
                            ->label('並び順')
                            ->options([
                                'newest' => '登録が新しい順',
                                'price_asc' => '価格の安い順',
                                'price_desc' => '価格の高い順',
                                'year_desc' => '年式の新しい順',
                            ])
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'price_asc' => $query->reorder()->orderBy('price'),
                            'price_desc' => $query->reorder()->orderByDesc('price'),
                            'year_desc' => $query->reorder()->orderByDesc('year'),
                            default => $query,
                        };
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('mark_sold')
                    ->label(fn ($record) => $record->status === 'sold' ? '在庫に戻す' : '売約済')
                    ->icon(fn ($record) => $record->status === 'sold' ? 'heroicon-o-arrow-uturn-left' : 'heroicon-o-x-circle')
                    ->color(fn ($record) => $record->status === 'sold' ? 'gray' : 'danger')
                    ->requiresConfirmation(fn ($record) => $record->status !== 'sold')
                    ->modalHeading('売約済みに変更しますか？')
                    ->modalDescription('売約済みにすると、90日後にこの車両の詳細データ・写真・履歴PDFは自動的に完全削除されます。')
                    ->modalSubmitActionLabel('売約済みにする')
                    ->action(function ($record) {
                        if ($record->status === 'sold') {
                            $record->update(['status' => 'available', 'sold_at' => null]);

                            Notification::make()
                                ->title('在庫ありに戻しました')
                                ->body('90日後の自動削除は解除されました。')
                                ->success()
                                ->send();

                            return;
                        }

                        $soldAt = $record->sold_at ?? now();
                        $deleteDate = $soldAt->copy()->addDays(90)->format('Y年m月d日');

                        $record->update([
                            'status' => 'sold',
                            'sold_at' => $soldAt,
                        ]);

                        Notification::make()
                            ->title('売約済みに設定しました')
                            ->body("この車両の詳細・写真・PDFは90日後（{$deleteDate}）に自動的に完全削除されます。")
                            ->warning()
                            ->persistent()
                            ->send();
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

    protected static function listingMeta(CarListing $record): string
    {
        return collect([
            $record->year ? $record->year.'年式' : null,
            $record->mileage !== null ? number_format((int) $record->mileage).' km' : null,
            CarListing::bodyTypeOptions()[$record->body_type] ?? null,
            $record->updated_at?->format('Y/m/d').' 更新',
        ])->filter()->implode(' · ');
    }

    protected static function listingFlags(CarListing $record): string
    {
        $chip = fn (string $label, string $classes): string => '<span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1 '.$classes.'">'.$label.'</span>';

        $chips = [
            $record->published
                ? $chip('公開', 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-400/10 dark:text-emerald-300 dark:ring-emerald-400/30')
                : $chip('下書き', 'bg-gray-100 text-gray-600 ring-gray-200 dark:bg-white/5 dark:text-gray-300 dark:ring-white/10'),
        ];

        if ($record->is_featured) {
            $chips[] = $chip('新着', 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-400/10 dark:text-amber-300 dark:ring-amber-400/30');
        }

        if ($record->is_popular) {
            $chips[] = $chip('人気', 'bg-rose-50 text-rose-700 ring-rose-200 dark:bg-rose-400/10 dark:text-rose-300 dark:ring-rose-400/30');
        }

        if ($record->status === 'sold' && $record->sold_at) {
            $daysLeft = max(0, (int) now()->diffInDays($record->sold_at->copy()->addDays(90), false));
            $chips[] = $chip("自動削除まで残り{$daysLeft}日", 'bg-red-50 text-red-700 ring-red-200 dark:bg-red-400/10 dark:text-red-300 dark:ring-red-400/30');
        }

        return '<span class="inline-flex flex-wrap gap-1.5">'.implode('', $chips).'</span>';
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
