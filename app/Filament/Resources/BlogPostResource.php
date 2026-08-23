<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages;
use App\Models\BlogPost;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Blog';

    protected static ?string $navigationLabel = 'Articles';

    protected static ?string $modelLabel = 'article';

    protected static ?string $pluralModelLabel = 'articles';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Article')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        Forms\Components\TextInput::make('slug')->label('URL')->required()->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('category')->label('Category'),
                        Forms\Components\TextInput::make('read_time')->label('Read time')->placeholder('6 min'),
                        Forms\Components\DatePicker::make('published_at')->label('Date')->native(false),
                        Forms\Components\ColorPicker::make('accent')->label('Color')->default('#c45c26'),
                        Forms\Components\Toggle::make('featured')->label('Featured')->default(false),
                        Forms\Components\Toggle::make('is_published')->label('Published')->default(true),
                        Forms\Components\TextInput::make('sort_order')->label('Order')->numeric()->default(0),
                        Forms\Components\Textarea::make('excerpt')->label('Summary')->rows(3)->columnSpanFull(),
                        Forms\Components\FileUpload::make('image')
                            ->label('Image')
                            ->image()
                            ->directory('blog')
                            ->disk('public')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('image_alt')->label('Image text')->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Body')
                    ->schema([
                        Forms\Components\Repeater::make('body')
                            ->label('')
                            ->simple(
                                Forms\Components\Textarea::make('paragraph')
                                    ->label('Paragraph')
                                    ->rows(4)
                                    ->required(),
                            )
                            ->defaultItems(1)
                            ->columnSpanFull()
                            ->afterStateHydrated(function (Forms\Components\Repeater $component, $state) {
                                if (is_array($state) && array_is_list($state) && isset($state[0]) && is_string($state[0])) {
                                    $component->state(collect($state)->map(fn ($p) => ['paragraph' => $p])->all());
                                }
                            })
                            ->dehydrateStateUsing(fn ($state) => collect($state ?? [])->pluck('paragraph')->filter()->values()->all()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('image')->disk('public'),
                Tables\Columns\TextColumn::make('title')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('category')->badge(),
                Tables\Columns\IconColumn::make('featured')->boolean(),
                Tables\Columns\IconColumn::make('is_published')->boolean()->label('Live'),
                Tables\Columns\TextColumn::make('published_at')->date(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlogPosts::route('/'),
            'create' => Pages\CreateBlogPost::route('/create'),
            'edit' => Pages\EditBlogPost::route('/{record}/edit'),
        ];
    }
}
