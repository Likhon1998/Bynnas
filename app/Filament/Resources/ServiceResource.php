<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationGroup = 'Catalog';

    protected static ?string $navigationLabel = 'Services';

    protected static ?string $modelLabel = 'service';

    protected static ?string $pluralModelLabel = 'services';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Service')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Name')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                    Forms\Components\TextInput::make('slug')->label('URL')->required()->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('kicker')->label('Small title'),
                    Forms\Components\TextInput::make('num')->label('Number')->placeholder('01'),
                    Forms\Components\ColorPicker::make('accent')->label('Color')->default('#06b6d4'),
                    Forms\Components\TextInput::make('icon')->label('Icon'),
                    Forms\Components\TextInput::make('face')->label('Face'),
                    Forms\Components\TextInput::make('pos')->label('Position')->placeholder('tl / tr / bl / br'),
                    Forms\Components\Toggle::make('is_published')->label('Published')->default(true),
                    Forms\Components\TextInput::make('sort_order')->label('Order')->numeric()->default(0),
                    Forms\Components\Textarea::make('text')->label('Short text')->rows(2)->columnSpanFull(),
                    Forms\Components\Textarea::make('lead')->label('Page text')->rows(3)->columnSpanFull(),
                ]),
            Forms\Components\Repeater::make('sections')
                ->label('Sections')
                ->schema([
                    Forms\Components\TextInput::make('title')->label('Title')->required(),
                    Forms\Components\Textarea::make('text')->label('Text')->rows(3)->required(),
                ])
                ->columnSpanFull(),
            Forms\Components\TagsInput::make('points')->label('Tags')->placeholder('Add a tag')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('num')->label('#'),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\ColorColumn::make('accent'),
                Tables\Columns\IconColumn::make('is_published')->boolean()->label('Live'),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
