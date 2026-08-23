<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use ClearsSiteCache;

    protected $fillable = ['group', 'key', 'value'];

    protected $casts = [
        'value' => 'array',
    ];

    public static function getValue(string $group, string $key, mixed $default = null): mixed
    {
        $row = static::query()->where('group', $group)->where('key', $key)->first();

        return $row?->value ?? $default;
    }

    public static function setValue(string $group, string $key, mixed $value): void
    {
        static::query()->updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => $value],
        );
    }

    public static function group(string $group): array
    {
        return static::query()
            ->where('group', $group)
            ->get()
            ->mapWithKeys(fn ($row) => [$row->key => $row->value])
            ->all();
    }
}
