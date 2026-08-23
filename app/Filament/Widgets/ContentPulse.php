<?php

namespace App\Filament\Widgets;

use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentPulse extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $liveProducts = Product::query()->where('is_published', true)->count();
        $liveServices = Service::query()->where('is_published', true)->count();
        $livePosts = BlogPost::query()->where('is_published', true)->count();
        $liveQuotes = Testimonial::query()->where('is_published', true)->count();

        return [
            Stat::make('Products', (string) $liveProducts)
                ->description('Published')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning'),
            Stat::make('Services', (string) $liveServices)
                ->description('Published')
                ->descriptionIcon('heroicon-m-wrench-screwdriver')
                ->color('success'),
            Stat::make('Articles', (string) $livePosts)
                ->description('Published')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('info'),
            Stat::make('Reviews', (string) $liveQuotes)
                ->description('Published')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('primary'),
        ];
    }
}
