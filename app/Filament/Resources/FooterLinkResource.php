<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterLinkResource\Pages;
use App\Models\FooterLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FooterLinkResource extends Resource
{
    protected static ?string $model = FooterLink::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationGroup = 'Menu';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Footer links';

    protected static ?string $modelLabel = 'footer link';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Footer link')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('column')
                            ->options([
                                'Solutions' => 'Solutions',
                                'Products' => 'Products',
                                'Company' => 'Company',
                                'Contact' => 'Contact',
                            ])
                            ->required()
                            ->searchable(),
                        Forms\Components\TextInput::make('label')->label('Label')->required(),
                        Forms\Components\TextInput::make('href')
                            ->label('Link')
                            ->required()
                            ->columnSpanFull()
                            ->placeholder('#process or mailto:…'),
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
                Tables\Columns\TextColumn::make('column')->badge()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('href')->limit(40)->searchable(),
                Tables\Columns\ToggleColumn::make('is_published')->label('Live'),
                Tables\Columns\TextColumn::make('sort_order')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('column')
                    ->options([
                        'Solutions' => 'Solutions',
                        'Products' => 'Products',
                        'Company' => 'Company',
                        'Contact' => 'Contact',
                    ]),
                Tables\Filters\TernaryFilter::make('is_published')->label('Live'),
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
            'index' => Pages\ListFooterLinks::route('/'),
            'create' => Pages\CreateFooterLink::route('/create'),
            'edit' => Pages\EditFooterLink::route('/{record}/edit'),
        ];
    }
}
