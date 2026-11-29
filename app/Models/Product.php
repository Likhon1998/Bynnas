<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use ClearsSiteCache;

    protected $fillable = [
        'slug', 'title', 'short_name', 'kicker', 'industry', 'text', 'lead',
        'hook', 'cta_label', 'win', 'accent', 'icon', 'face', 'image', 'url',
        'sections', 'points', 'featured', 'is_published', 'sort_order',
    ];

    protected $casts = [
        'sections' => 'array',
        'points' => 'array',
        'featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'http')
            ? $this->image
            : Storage::disk('public')->url($this->image);
    }
}
