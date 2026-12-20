<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves the Urdu site under /ur. The prefix becomes the request's base path, so routes
 * match as usual and every generated link keeps the visitor's language.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $site = $request->getSchemeAndHttpHost().$request->getBaseUrl();
        $urdu = $request->is('ur', 'ur/*');

        if ($urdu) {
            $base = $request->getBaseUrl().'/ur/index.php';

            $request->initialize(
                $request->query->all(),
                $request->request->all(),
                $request->attributes->all(),
                $request->cookies->all(),
                $request->files->all(),
                // A bare /ur needs its slash, or the prefix is not recognised.
                ['REQUEST_URI' => preg_replace('~^(.*?/ur)(?=\?|$)~', '$1/', $request->getRequestUri()), 'SCRIPT_NAME' => $base, 'PHP_SELF' => $base, 'SCRIPT_FILENAME' => public_path('index.php')] + $request->server->all(),
                $request->getContent(),
            );
        }

        app()->setLocale($urdu ? 'ur' : 'en');
        app()->instance('request', $request);

        // Files live beside the site, not under the language prefix.
        URL::useAssetOrigin(config('app.asset_url') ?: $site);
        $request->attributes->set('site_root', $site);

        return $next($request);
    }
}
