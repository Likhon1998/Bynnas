<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BlogPostResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\ServiceResource;
use App\Filament\Resources\TestimonialResource;
use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DeskBriefing extends Widget
{
    protected static string $view = 'filament.widgets.desk-briefing';

    protected static ?int $sort = 1;

    protected static bool $isDiscovered = false;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $user = auth()->user();

        $productCount = Product::query()->where('is_published', true)->count();
        $serviceCount = Service::query()->where('is_published', true)->count();
        $articleCount = BlogPost::query()->where('is_published', true)->count();
        $reviewCount = Testimonial::query()->where('is_published', true)->count();

        $weeks = $this->lastWeeks(8);

        return [
            'greeting' => $greeting,
            'name' => $user?->name ?: 'there',
            'stats' => [
                [
                    'label' => 'Products',
                    'value' => $productCount,
                    'tone' => 'purple',
                    'url' => ProductResource::getUrl('index'),
                    'spark' => $this->sparkline(
                        $this->weeklyCounts(Product::class, $weeks),
                        '#7c5cfc',
                    ),
                ],
                [
                    'label' => 'Services',
                    'value' => $serviceCount,
                    'tone' => 'green',
                    'url' => ServiceResource::getUrl('index'),
                    'spark' => $this->sparkline(
                        $this->weeklyCounts(Service::class, $weeks),
                        '#22c55e',
                    ),
                ],
                [
                    'label' => 'Articles',
                    'value' => $articleCount,
                    'tone' => 'blue',
                    'url' => BlogPostResource::getUrl('index'),
                    'spark' => $this->sparkline(
                        $this->weeklyCounts(BlogPost::class, $weeks),
                        '#3b82f6',
                    ),
                ],
                [
                    'label' => 'Reviews',
                    'value' => $reviewCount,
                    'tone' => 'orange',
                    'url' => TestimonialResource::getUrl('index'),
                    'spark' => $this->sparkline(
                        $this->weeklyCounts(Testimonial::class, $weeks),
                        '#f97316',
                    ),
                ],
            ],
            'chart' => $this->overviewChart(),
            'activity' => $this->recentActivity(),
            'topContent' => $this->topContent(),
            'actions' => [
                [
                    'label' => 'Add Product',
                    'url' => ProductResource::getUrl('create'),
                    'tone' => 'purple',
                    'icon' => 'cube',
                ],
                [
                    'label' => 'Add Service',
                    'url' => ServiceResource::getUrl('create'),
                    'tone' => 'green',
                    'icon' => 'wrench',
                ],
                [
                    'label' => 'Add Article',
                    'url' => BlogPostResource::getUrl('create'),
                    'tone' => 'blue',
                    'icon' => 'article',
                ],
                [
                    'label' => 'Add Review',
                    'url' => TestimonialResource::getUrl('create'),
                    'tone' => 'orange',
                    'icon' => 'chat',
                ],
            ],
        ];
    }

    /**
     * @return list<Carbon>
     */
    private function lastWeeks(int $count): array
    {
        return collect(range($count - 1, 0))
            ->map(fn (int $i) => now()->subWeeks($i)->startOfWeek())
            ->all();
    }

    /**
     * @param  class-string  $model
     * @param  list<Carbon>  $weeks
     * @return list<int>
     */
    private function weeklyCounts(string $model, array $weeks): array
    {
        return collect($weeks)
            ->map(function (Carbon $start) use ($model) {
                return $model::query()
                    ->whereBetween('created_at', [$start, $start->copy()->endOfWeek()])
                    ->count();
            })
            ->all();
    }

    /**
     * @param  list<int>  $values
     */
    private function sparkline(array $values, string $color): array
    {
        $width = 92;
        $height = 36;
        $max = max(1, ...$values);
        $count = max(1, count($values));
        $points = [];

        foreach ($values as $index => $value) {
            $x = $count === 1 ? $width / 2 : $index * ($width / ($count - 1));
            $y = $height - (($value / $max) * ($height - 8)) - 4;
            $points[] = round($x, 1).','.round($y, 1);
        }

        return [
            'points' => implode(' ', $points),
            'color' => $color,
            'width' => $width,
            'height' => $height,
        ];
    }

    private function overviewChart(): array
    {
        $months = collect(range(5, 0))->map(fn (int $i) => now()->subMonths($i)->startOfMonth());

        $series = [
            'products' => $months->map(fn (Carbon $month) => Product::query()->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])->count())->values()->all(),
            'services' => $months->map(fn (Carbon $month) => Service::query()->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])->count())->values()->all(),
            'articles' => $months->map(fn (Carbon $month) => BlogPost::query()->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])->count())->values()->all(),
        ];

        $width = 640;
        $height = 220;
        $max = max(1, ...$series['products'], ...$series['services'], ...$series['articles']);

        return [
            'labels' => $months->map(fn (Carbon $month) => $month->format('M'))->all(),
            'paths' => [
                'products' => $this->linePath($series['products'], $width, $height, $max),
                'services' => $this->linePath($series['services'], $width, $height, $max),
                'articles' => $this->linePath($series['articles'], $width, $height, $max),
            ],
            'width' => $width,
            'height' => $height,
        ];
    }

    /**
     * @param  list<int>  $values
     */
    private function linePath(array $values, int $width, int $height, int $max): string
    {
        $count = max(1, count($values));
        $coords = [];

        foreach ($values as $index => $value) {
            $x = $index * ($width / max(1, $count - 1));
            $y = $height - (($value / $max) * ($height * 0.78)) - ($height * 0.1);
            $coords[] = [round($x, 1), round($y, 1)];
        }

        $path = '';

        foreach ($coords as $index => [$x, $y]) {
            $path .= $index === 0 ? "M {$x} {$y}" : " L {$x} {$y}";
        }

        return $path;
    }

    private function recentActivity(): Collection
    {
        $mapItem = function ($record, string $title, string $tone, string $url) {
            $isNew = $record->created_at?->equalTo($record->updated_at);

            return [
                'title' => $isNew ? $title : str_replace(['added', 'published'], ['updated', 'updated'], $title),
                'detail' => $record->title ?? $record->by ?? '',
                'when' => $record->updated_at?->diffForHumans() ?? '',
                'tone' => $tone,
                'url' => $url,
                'at' => $record->updated_at,
            ];
        };

        return collect()
            ->merge(Product::query()->latest('updated_at')->limit(4)->get()->map(
                fn (Product $item) => $mapItem($item, 'New product added', 'purple', ProductResource::getUrl('edit', ['record' => $item]))
            ))
            ->merge(Service::query()->latest('updated_at')->limit(3)->get()->map(
                fn (Service $item) => $mapItem($item, 'New service added', 'green', ServiceResource::getUrl('edit', ['record' => $item]))
            ))
            ->merge(BlogPost::query()->latest('updated_at')->limit(3)->get()->map(
                fn (BlogPost $item) => $mapItem($item, 'New article published', 'blue', BlogPostResource::getUrl('edit', ['record' => $item]))
            ))
            ->merge(Testimonial::query()->latest('updated_at')->limit(3)->get()->map(
                fn (Testimonial $item) => [
                    'title' => 'New review from '.($item->by ?: 'a client'),
                    'detail' => $item->company ?: 'Review',
                    'when' => $item->updated_at?->diffForHumans() ?? '',
                    'tone' => 'orange',
                    'url' => TestimonialResource::getUrl('edit', ['record' => $item]),
                    'at' => $item->updated_at,
                ]
            ))
            ->sortByDesc('at')
            ->take(5)
            ->values();
    }

    private function topContent(): Collection
    {
        return collect()
            ->merge(Product::query()->latest('updated_at')->limit(4)->get()->map(fn (Product $item) => [
                'title' => $item->title,
                'type' => 'Product',
                'published' => (bool) $item->is_published,
                'date' => $item->updated_at,
                'url' => ProductResource::getUrl('edit', ['record' => $item]),
            ]))
            ->merge(Service::query()->latest('updated_at')->limit(3)->get()->map(fn (Service $item) => [
                'title' => $item->title,
                'type' => 'Service',
                'published' => (bool) $item->is_published,
                'date' => $item->updated_at,
                'url' => ServiceResource::getUrl('edit', ['record' => $item]),
            ]))
            ->merge(BlogPost::query()->latest('updated_at')->limit(3)->get()->map(fn (BlogPost $item) => [
                'title' => $item->title,
                'type' => 'Article',
                'published' => (bool) $item->is_published,
                'date' => $item->updated_at,
                'url' => BlogPostResource::getUrl('edit', ['record' => $item]),
            ]))
            ->merge(Testimonial::query()->latest('updated_at')->limit(3)->get()->map(fn (Testimonial $item) => [
                'title' => $item->by ? 'Review from '.$item->by : 'Client review',
                'type' => 'Review',
                'published' => (bool) $item->is_published,
                'date' => $item->updated_at,
                'url' => TestimonialResource::getUrl('edit', ['record' => $item]),
            ]))
            ->sortByDesc('date')
            ->take(6)
            ->values();
    }
}
