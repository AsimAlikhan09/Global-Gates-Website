<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SitemapService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(private SitemapService $sitemap) {}

    public function __invoke(): Response
    {
        return response($this->sitemap->xml())
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $body = 'User-agent: *'."\n"
            .'Disallow: /admin'."\n"
            .'Disallow: /case-tracker'."\n"
            .'Disallow: /eligibility'."\n\n"
            .'Sitemap: '.url('/sitemap.xml')."\n";

        return response($body)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
