<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public $timestamps = true;

    /**
     * Sensible placeholders so the site renders before any settings are saved.
     *
     * @var array<string, string>
     */
    public const DEFAULTS = [
        'company_name' => 'Global Gates Consultant',
        'license_number' => 'LICENSE-NO-PLACEHOLDER',
        'phone' => '+92 300 0000000',
        'whatsapp' => '92300000000',
        'email' => 'hello@globalgates.example',
        'address' => 'Lahore, Pakistan',
    ];

    /**
     * All settings merged over the defaults, cached until an admin saves one.
     *
     * @return array<string, string>
     */
    public static function values(): array
    {
        if (! Schema::hasTable('settings')) {
            return self::DEFAULTS;
        }

        return Cache::rememberForever('settings.values', function () {
            return self::query()->pluck('value', 'key')->all() + self::DEFAULTS;
        });
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return self::values()[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public static function flushCache(): void
    {
        Cache::forget('settings.values');
    }
}
