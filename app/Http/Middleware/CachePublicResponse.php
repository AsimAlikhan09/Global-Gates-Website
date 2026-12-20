<?php

namespace App\Http\Middleware;

use App\Support\ContentCache;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Full-page cache for anonymous, form-free public GET pages.
 * Cached under a versioned key so content changes invalidate every page at once.
 */
class CachePublicResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('cache.page_cache_enabled')
            || ! $request->isMethod('GET')
            || $request->user()
            || ! in_array($request->route()?->getName(), config('cache.page_cache_routes'), true)
        ) {
            return $next($request);
        }

        $key = 'page.v'.ContentCache::version().'.'.app()->getLocale().'.'.sha1($request->fullUrl());

        if ($html = Cache::get($key)) {
            return response($html)->header('X-Page-Cache', 'HIT');
        }

        $response = $next($request);

        if ($response->getStatusCode() === 200
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
        ) {
            Cache::put($key, $response->getContent(), config('cache.page_ttl'));
            $response->headers->set('X-Page-Cache', 'MISS');
        }

        return $response;
    }
}
