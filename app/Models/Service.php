<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use ClearsSiteCache;

    protected $fillable = [
        'slug', 'title', 'kicker', 'num', 'text', 'lead', 'accent', 'icon',
        'face', 'pos', 'sections', 'points', 'is_published', 'sort_order',
    ];

    protected $casts = [
        'sections' => 'array',
        'points' => 'array',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }
}
