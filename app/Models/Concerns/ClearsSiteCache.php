<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

trait ClearsSiteCache
{
    public static function bootClearsSiteCache(): void
    {
        static::saved(fn () => Cache::forget('vrx.site.payload'));
        static::deleted(fn () => Cache::forget('vrx.site.payload'));
    }
}
