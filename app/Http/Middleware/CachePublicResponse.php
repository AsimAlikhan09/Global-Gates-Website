<?php

namespace App\Http\Middleware;

use App\Support\ContentCache;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Full-page cache for form-free public GET pages. Runs before the session starts,
 * so a cached page costs two cache reads and no database session.
 * Cached under a versioned key so content changes invalidate every page at once.
 */
class CachePublicResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('cache.page_cache_enabled')
            || ! $request->isMethod('GET')
            || ! $request->routeIs(config('cache.page_cache_routes'))
        ) {
            return $next($request);
        }

        // Only parameters that change the page count; campaign tags must not fill the cache.
        $key = 'page.v'.ContentCache::version().'.'.sha1(
            $request->url().'|'.$request->integer('page', 1).'|'.$request->string('category')
        );

        if ($html = Cache::get($key)) {
            return $this->revalidated($request, response($html)->header('X-Page-Cache', 'HIT'));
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

    /**
     * Lets a returning browser keep its copy when the page has not changed.
     */
    private function revalidated(Request $request, Response $response): Response
    {
        $response->setEtag(md5((string) $response->getContent()));
        $response->headers->set('Cache-Control', 'private, no-cache');
        $response->isNotModified($request);

        return $response;
    }
}
