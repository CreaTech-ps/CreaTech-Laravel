<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'value',
        'type',
        'group',
    ];

    public const CACHE_TTL_SECONDS = 3600;

    /**
     * Get setting value by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('setting_key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    /**
     * Get setting value by key (cached)
     */
    public static function getCachedValue(string $key, $default = null)
    {
        return Cache::remember("setting.{$key}", self::CACHE_TTL_SECONDS, function () use ($key, $default) {
            return self::getValue($key, $default);
        });
    }

    /**
     * Set setting value by key
     */
    public static function setValue($key, $value, $type = 'text', $group = null)
    {
        $result = self::updateOrCreate(
            ['setting_key' => $key],
            ['value' => $value, 'type' => $type, 'group' => $group]
        );
        Cache::forget("setting.{$key}");
        Cache::forget('settings.'.$group);

        return $result;
    }

    /**
     * Get all settings by group
     */
    public static function getByGroup($group)
    {
        return self::where('group', $group)->get()->pluck('value', 'setting_key');
    }

    /**
     * Get all settings by group (cached)
     */
    public static function getCachedByGroup(string $group): array
    {
        return Cache::remember('settings.'.$group, self::CACHE_TTL_SECONDS, function () use ($group) {
            return self::getByGroup($group)->all();
        });
    }
}
