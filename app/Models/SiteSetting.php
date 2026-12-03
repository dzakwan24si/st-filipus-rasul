<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allCached();

        return array_key_exists($key, $settings) && $settings[$key] !== null && $settings[$key] !== ''
            ? $settings[$key]
            : $default;
    }

    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : $value, 'group' => $group]
        );

        Cache::forget('site_settings_all');
    }

    public static function allCached(): array
    {
        return Cache::rememberForever('site_settings_all', function () {
            return static::query()
                ->selectRaw("`key`, CASE WHEN `value` LIKE 'data:image/%' THEN CONCAT('__db__:', COALESCE(UNIX_TIMESTAMP(updated_at), 1)) ELSE `value` END AS `val`")
                ->pluck('val', 'key')
                ->toArray();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('site_settings_all');
    }
}
