<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\Cache;

class ManageSiteContent extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';

    protected static string $view = 'filament.pages.manage-site-content';

    protected static ?string $navigationLabel = 'Site text';

    protected static ?string $title = 'Site text';

    protected static ?string $navigationGroup = 'Content';

    protected static ?int $navigationSort = 0;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'brand' => SiteSetting::group('brand') ?: [
                'name' => 'BYNNAS',
                'tagline' => 'Bynnas IT Solutions provides operational software for retail, hospitality, pharmacy, and transport organizations.',
            ],
            'hero' => SiteSetting::group('hero') ?: [],
            'process' => SiteSetting::group('process') ?: [],
            'mission' => SiteSetting::group('mission') ?: [],
            'clients' => SiteSetting::group('clients') ?: [],
            'blog' => SiteSetting::group('blog') ?: [],
            'suite' => SiteSetting::group('suite') ?: [],
            'services' => SiteSetting::group('services') ?: [],
            'contact' => SiteSetting::group('contact') ?: [],
            'seo' => SiteSetting::group('seo') ?: [],
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->persistTabInQueryString('tab')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Brand')
                            ->icon('heroicon-m-building-office-2')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->schema([
                                        Forms\Components\TextInput::make('brand.name')
                                            ->label('Name')
                                            ->required(),
                                        Forms\Components\Textarea::make('brand.tagline')
                                            ->label('Tagline')
                                            ->rows(3),
                                        Forms\Components\TextInput::make('seo.title')
                                            ->label('Page title'),
                                        Forms\Components\Textarea::make('seo.description')
                                            ->label('Search description')
                                            ->rows(2),
                                    ]),
                            ]),
                        Forms\Components\Tabs\Tab::make('Hero')
                            ->icon('heroicon-m-sparkles')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('hero.line_one')
                                            ->label('Line 1')
                                            ->required()
                                            ->columnSpan(1),
                                        Forms\Components\TextInput::make('hero.line_two')
                                            ->label('Line 2')
                                            ->required()
                                            ->columnSpan(1),
                                        Forms\Components\TextInput::make('hero.title_highlight')
                                            ->label('Line 3 (highlight)')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('hero.description')
                                            ->label('Subline')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('hero.primary_label')->label('Main button'),
                                        Forms\Components\TextInput::make('hero.primary_href')->label('Main button link'),
                                        Forms\Components\TextInput::make('hero.ghost_label')->label('Second button'),
                                        Forms\Components\TextInput::make('hero.ghost_href')->label('Second button link'),
                                    ]),
                                Forms\Components\Section::make('Boxes')
                                    ->schema([
                                        Forms\Components\Repeater::make('hero.pillars')
                                            ->label('')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')->label('Title')->required(),
                                                Forms\Components\Textarea::make('text')->label('Text')->rows(2)->required(),
                                            ])
                                            ->defaultItems(0)
                                            ->collapsible()
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                        Forms\Components\Tabs\Tab::make('Products')
                            ->icon('heroicon-m-squares-2x2')
                            ->schema([
                                Forms\Components\Section::make('Product section')
                                    ->schema([
                                        Forms\Components\TextInput::make('suite.title')->label('Title'),
                                        Forms\Components\Textarea::make('suite.subtitle')->label('Text')->rows(2),
                                    ]),
                                Forms\Components\Section::make('Service section')
                                    ->schema([
                                        Forms\Components\TextInput::make('services.kicker')->label('Small title'),
                                        Forms\Components\Textarea::make('services.title')
                                            ->label('Title')
                                            ->rows(2),
                                        Forms\Components\Textarea::make('services.subtitle')->label('Text')->rows(2),
                                    ]),
                            ]),
                        Forms\Components\Tabs\Tab::make('Process')
                            ->icon('heroicon-m-queue-list')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->schema([
                                        Forms\Components\TextInput::make('process.kicker')->label('Small title'),
                                        Forms\Components\TextInput::make('process.title')->label('Title'),
                                        Forms\Components\Textarea::make('process.description')->label('Text')->rows(3),
                                    ]),
                            ]),
                        Forms\Components\Tabs\Tab::make('Mission')
                            ->icon('heroicon-m-flag')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('mission.title')->label('Title')->columnSpanFull(),
                                        Forms\Components\Textarea::make('mission.description')->label('Text')->rows(3)->columnSpanFull(),
                                        Forms\Components\TextInput::make('mission.cta_label')->label('Button'),
                                        Forms\Components\TextInput::make('mission.cta_href')->label('Button link'),
                                    ]),
                                Forms\Components\Section::make('Numbers')
                                    ->schema([
                                        Forms\Components\Repeater::make('mission.metrics')
                                            ->label('')
                                            ->schema([
                                                Forms\Components\TextInput::make('value')->label('Number')->required(),
                                                Forms\Components\TextInput::make('label')->label('Label')->required(),
                                            ])
                                            ->columns(2)
                                            ->defaultItems(0)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                        Forms\Components\Tabs\Tab::make('Clients')
                            ->icon('heroicon-m-chat-bubble-bottom-center-text')
                            ->schema([
                                Forms\Components\Section::make('Client section')
                                    ->schema([
                                        Forms\Components\TextInput::make('clients.kicker')->label('Small title'),
                                        Forms\Components\TextInput::make('clients.title')->label('Title'),
                                        Forms\Components\Textarea::make('clients.subtitle')->label('Text')->rows(2),
                                        Forms\Components\TextInput::make('clients.logos_label')->label('Logo row title'),
                                    ]),
                                Forms\Components\Section::make('Blog section')
                                    ->schema([
                                        Forms\Components\TextInput::make('blog.kicker')->label('Home small title'),
                                        Forms\Components\TextInput::make('blog.title')->label('Home title'),
                                        Forms\Components\Textarea::make('blog.subtitle')->label('Home text')->rows(2),
                                        Forms\Components\TextInput::make('blog.index_title')->label('Blog page title'),
                                        Forms\Components\Textarea::make('blog.index_intro')->label('Blog page text')->rows(2),
                                    ]),
                            ]),
                        Forms\Components\Tabs\Tab::make('Contact')
                            ->icon('heroicon-m-envelope')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('contact.email')->label('Email')->email(),
                                        Forms\Components\TextInput::make('contact.phone')->label('Phone'),
                                        Forms\Components\TextInput::make('contact.website')->label('Website'),
                                        Forms\Components\TextInput::make('contact.copyright')->label('Copyright'),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach (['brand', 'hero', 'process', 'mission', 'clients', 'blog', 'suite', 'services', 'contact', 'seo'] as $group) {
            foreach (($state[$group] ?? []) as $key => $value) {
                SiteSetting::setValue($group, $key, $value);
            }
        }

        Cache::forget('vrx.site.payload');

        Notification::make()
            ->title('Saved')
            ->success()
            ->send();
    }
}
