<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = '固定ページ';

    protected static ?string $modelLabel = '固定ページ';

    protected static ?string $pluralModelLabel = '固定ページ';

    protected static ?string $navigationGroup = 'コンテンツ';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('ページ情報')->schema([
                Forms\Components\TextInput::make('title_ja')
                    ->label('タイトル（日本語）')
                    ->required()
                    ->maxLength(200)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Forms\Set $set, ?string $state, string $operation) {
                        if ($operation === 'create' && filled($state)) {
                            $set('slug', Str::slug($state) ?: 'page-'.now()->format('YmdHis'));
                        }
                    }),
                Forms\Components\TextInput::make('title_en')
                    ->label('タイトル（英語）')
                    ->required()
                    ->maxLength(200),
                Forms\Components\TextInput::make('slug')
                    ->label('URLスラッグ')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true)
                    ->alphaDash()
                    ->helperText('公開URLは /ja/pages/スラッグ になります。英数字とハイフンのみ。'),
                Forms\Components\TextInput::make('sort_order')
                    ->label('表示順')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
                Forms\Components\Toggle::make('published')
                    ->label('公開する')
                    ->default(true),
                Forms\Components\Toggle::make('show_in_footer')
                    ->label('フッターに表示する')
                    ->default(true),
            ])->columns(2),

            Forms\Components\Section::make('本文')->schema([
                Forms\Components\RichEditor::make('body_ja')
                    ->label('本文（日本語）')
                    ->required()
                    ->columnSpanFull()
                    ->toolbarButtons(['bold', 'italic', 'h2', 'h3', 'bulletList', 'orderedList', 'link', 'blockquote', 'undo', 'redo']),
                Forms\Components\RichEditor::make('body_en')
                    ->label('本文（英語）')
                    ->columnSpanFull()
                    ->toolbarButtons(['bold', 'italic', 'h2', 'h3', 'bulletList', 'orderedList', 'link', 'blockquote', 'undo', 'redo']),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')->label('順')->sortable(),
                Tables\Columns\TextColumn::make('title_ja')->label('タイトル')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')->label('スラッグ')->searchable(),
                Tables\Columns\IconColumn::make('published')->label('公開')->boolean(),
                Tables\Columns\IconColumn::make('show_in_footer')->label('フッター')->boolean(),
                Tables\Columns\TextColumn::make('updated_at')->label('更新')->dateTime('Y/m/d H:i')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('表示')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Page $record) => route('pages.show', ['locale' => 'ja', 'page' => $record->slug]))
                    ->openUrlInNewTab()
                    ->visible(fn (Page $record) => $record->published),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
