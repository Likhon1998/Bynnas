<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\BlogPost;
use App\Models\ClientLogo;
use App\Models\FooterLink;
use App\Models\NavItem;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;

class SiteContentService
{
    public function payload(): array
    {
        return Cache::remember('vrx.site.payload', 60, function () {
            return [
                'brand' => SiteSetting::group('brand'),
                'seo' => SiteSetting::group('seo'),
                'hero' => SiteSetting::group('hero'),
                'process' => SiteSetting::group('process'),
                'mission' => SiteSetting::group('mission'),
                'clients' => SiteSetting::group('clients'),
                'blog' => SiteSetting::group('blog'),
                'suite' => SiteSetting::group('suite'),
                'servicesSection' => SiteSetting::group('services'),
                'contact' => SiteSetting::group('contact'),
                'nav' => NavItem::published()->get(['label', 'href', 'is_dropdown'])->map(fn ($i) => [
                    'label' => $i->label,
                    'href' => $i->href,
                    'dropdown' => $i->is_dropdown,
                ])->values(),
                'products' => Product::published()->get()->map(fn (Product $p) => $this->mapProduct($p))->values(),
                'services' => Service::published()->get()->map(fn (Service $s) => $this->mapService($s))->values(),
                'processSteps' => ProcessStep::published()->get(['n', 'title', 'text'])->values(),
                'achievements' => Achievement::published()->get(['value', 'label', 'mark'])->values(),
                'testimonials' => Testimonial::published()->get(['text', 'by', 'company', 'initial', 'color', 'rating'])->values(),
                'clientLogos' => ClientLogo::published()->get()->map(fn (ClientLogo $l) => [
                    'name' => $l->name,
                    'image' => $l->imageUrl(),
                    'url' => $l->url,
                ])->values(),
                'blogPosts' => BlogPost::published()->get()->map(fn (BlogPost $b) => $this->mapBlog($b))->values(),
                'footerLinks' => FooterLink::published()->get(['column', 'label', 'href'])->groupBy('column')->map->values(),
                'socialLinks' => SocialLink::published()->get(['label', 'href'])->values(),
            ];
        });
    }

    protected function mapProduct(Product $p): array
    {
        return [
            'id' => $p->slug,
            'title' => $p->title,
            'short' => $p->short_name ?: $p->title,
            'featured' => $p->featured,
            'face' => $p->face,
            'icon' => $p->icon,
            'kicker' => $p->kicker,
            'industry' => $p->industry,
            'text' => $p->text,
            'lead' => $p->lead,
            'hook' => $p->hook,
            'cta' => $p->cta_label,
            'win' => $p->win,
            'accent' => $p->accent,
            'image' => $p->imageUrl(),
            'url' => $p->url,
            'sections' => $p->sections ?? [],
            'points' => $p->points ?? [],
        ];
    }

    protected function mapService(Service $s): array
    {
        return [
            'id' => $s->slug,
            'title' => $s->title,
            'kicker' => $s->kicker,
            'num' => $s->num,
            'text' => $s->text,
            'lead' => $s->lead,
            'accent' => $s->accent,
            'icon' => $s->icon,
            'face' => $s->face,
            'pos' => $s->pos,
            'sections' => $s->sections ?? [],
            'points' => $s->points ?? [],
        ];
    }

    protected function mapBlog(BlogPost $b): array
    {
        return [
            'id' => $b->slug,
            'title' => $b->title,
            'category' => $b->category,
            'excerpt' => $b->excerpt,
            'body' => $b->body ?? [],
            'image' => $b->imageUrl(),
            'imageAlt' => $b->image_alt,
            'accent' => $b->accent,
            'readTime' => $b->read_time,
            'date' => optional($b->published_at)?->format('Y-m-d'),
            'featured' => $b->featured,
        ];
    }
}
