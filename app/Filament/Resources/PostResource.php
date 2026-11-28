<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'ブログ';

    protected static ?string $modelLabel = '記事';

    protected static ?string $pluralModelLabel = 'ブログ';

    protected static ?string $navigationGroup = 'コンテンツ';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('記事')->schema([
                Forms\Components\TextInput::make('title_ja')
                    ->label('タイトル（日本語）')
                    ->required()
                    ->maxLength(200),
                Forms\Components\TextInput::make('title_en')
                    ->label('タイトル（英語）')
                    ->required()
                    ->maxLength(200),
                Forms\Components\TextInput::make('slug')
                    ->label('URLスラッグ')
                    ->required()
                    ->maxLength(120)
                    ->unique(ignoreRecord: true)
                    ->alphaDash()
                    ->helperText('公開URLは /ja/blog/スラッグ になります。'),
                Forms\Components\DateTimePicker::make('published_at')
                    ->label('公開日時')
                    ->seconds(false)
                    ->default(now()),
                Forms\Components\Toggle::make('published')
                    ->label('公開する')
                    ->default(true),
                Forms\Components\FileUpload::make('cover')
                    ->label('カバー画像')
                    ->disk('public')
                    ->image()
                    ->directory('blog-covers')
                    ->imageResizeMode('contain')
                    ->imageResizeTargetWidth('1600')
                    ->imageResizeTargetHeight('900'),
                Forms\Components\Textarea::make('excerpt_ja')
                    ->label('抜粋（日本語）')
                    ->rows(2)
                    ->maxLength(300),
                Forms\Components\Textarea::make('excerpt_en')
                    ->label('抜粋（英語）')
                    ->rows(2)
                    ->maxLength(300),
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
                Tables\Columns\ImageColumn::make('cover')->label('画像')->disk('public')->square(),
                Tables\Columns\TextColumn::make('title_ja')->label('タイトル')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('published')->label('公開')->boolean(),
                Tables\Columns\TextColumn::make('published_at')->label('公開日時')->dateTime('Y/m/d H:i')->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('表示')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Post $record) => route('blog.show', ['locale' => 'ja', 'post' => $record->slug]))
                    ->openUrlInNewTab()
                    ->visible(fn (Post $record) => $record->published),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
