<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Version-based content cache that works on any cache driver (no tags needed).
 * Bumping the version invalidates every cached key at once.
 */
class ContentCache
{
    private const VERSION_KEY = 'content.version';

    public static function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 1);
    }

    public static function remember(string $key, Closure $callback): mixed
    {
        return Cache::remember(
            'content.v'.self::version().'.'.$key,
            config('cache.content_ttl'),
            $callback,
        );
    }

    public static function flush(): void
    {
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }
}
