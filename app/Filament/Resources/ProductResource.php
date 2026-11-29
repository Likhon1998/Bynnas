<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Catalog';

    protected static ?string $navigationLabel = 'Products';

    protected static ?string $modelLabel = 'product';

    protected static ?string $pluralModelLabel = 'products';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Product')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        Forms\Components\TextInput::make('slug')
                            ->label('URL')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('short_name')->label('Short name'),
                        Forms\Components\TextInput::make('kicker')->label('Small title'),
                        Forms\Components\TextInput::make('industry')->label('Industry'),
                        Forms\Components\ColorPicker::make('accent')->label('Color')->required()->default('#c45c26'),
                        Forms\Components\TextInput::make('icon')->label('Icon'),
                        Forms\Components\TextInput::make('face')->label('Face'),
                        Forms\Components\FileUpload::make('image')
                            ->label('Image')
                            ->image()
                            ->directory('products')
                            ->disk('public')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('url')
                            ->label('Live site URL')
                            ->url()
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('featured')->label('Featured')->default(false),
                        Forms\Components\Toggle::make('is_published')->label('Published')->default(true),
                        Forms\Components\TextInput::make('sort_order')->label('Order')->numeric()->default(0),
                    ]),
                Forms\Components\Section::make('Text')
                    ->schema([
                        Forms\Components\Textarea::make('text')->label('Short text')->rows(2)->columnSpanFull(),
                        Forms\Components\Textarea::make('lead')->label('Page text')->rows(3)->columnSpanFull(),
                        Forms\Components\TextInput::make('hook')->label('Hook')->columnSpanFull(),
                        Forms\Components\TextInput::make('cta_label')->label('Button'),
                        Forms\Components\Textarea::make('win')->label('Result')->rows(3)->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Sections')
                    ->schema([
                        Forms\Components\Repeater::make('sections')
                            ->label('')
                            ->schema([
                                Forms\Components\TextInput::make('title')->label('Title')->required(),
                                Forms\Components\Textarea::make('text')->label('Text')->rows(3)->required(),
                            ])
                            ->defaultItems(0)
                            ->collapsible()
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Tags')
                    ->schema([
                        Forms\Components\TagsInput::make('points')
                            ->label('')
                            ->placeholder('Add a tag')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('short_name')->label('Short'),
                Tables\Columns\ColorColumn::make('accent'),
                Tables\Columns\IconColumn::make('featured')->boolean(),
                Tables\Columns\IconColumn::make('is_published')->boolean()->label('Live'),
                Tables\Columns\TextColumn::make('sort_order')->sortable(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
