<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NavItemResource\Pages;
use App\Models\NavItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NavItemResource extends Resource
{
    protected static ?string $model = NavItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';

    protected static ?string $navigationGroup = 'Menu';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Main menu';

    protected static ?string $modelLabel = 'menu item';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Menu item')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('label')->label('Label')->required(),
                        Forms\Components\TextInput::make('href')
                            ->label('Link')
                            ->required()
                            ->placeholder('#suite or /blog'),
                        Forms\Components\Toggle::make('is_dropdown')
                            ->label('Dropdown')
                            ->default(false),
                        Forms\Components\Toggle::make('is_published')->label('Published')->default(true),
                        Forms\Components\TextInput::make('sort_order')->label('Order')->numeric()->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('href')->searchable(),
                Tables\Columns\IconColumn::make('is_dropdown')->boolean()->label('Dropdown'),
                Tables\Columns\ToggleColumn::make('is_published')->label('Live'),
                Tables\Columns\TextColumn::make('sort_order')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')->label('Live'),
                Tables\Filters\TernaryFilter::make('is_dropdown')->label('Dropdown'),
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
            'index' => Pages\ListNavItems::route('/'),
            'create' => Pages\CreateNavItem::route('/create'),
            'edit' => Pages\EditNavItem::route('/{record}/edit'),
        ];
    }
}
