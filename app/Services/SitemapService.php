<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Post;
use App\Models\Program;
use App\Models\Service;
use App\Support\ContentCache;
use Illuminate\Database\Eloquent\Collection;

class SitemapService
{
    /**
     * The rendered sitemap.xml, cached as a plain string so it is safe on
     * every cache driver (no model/collection serialization needed).
     */
    public function xml(): string
    {
        return ContentCache::remember('sitemap.xml', function (): string {
            return view('public.sitemap', $this->data())->render();
        });
    }

    /**
     * List-only data used to render sitemap.xml.
     *
     * @return array<string, Collection<int, mixed>>
     */
    private function data(): array
    {
        return [
            'services' => Service::query()->active()->ordered()->select(['id', 'slug', 'updated_at'])->get(),
            'countries' => Country::query()->active()->ordered()->select(['id', 'slug', 'updated_at'])->get(),
            'programs' => Program::query()->active()->select(['id', 'slug', 'updated_at'])->orderBy('sort_order')->get(),
            'posts' => Post::query()->published()->select(['id', 'slug', 'updated_at'])->orderByDesc('published_at')->get(),
        ];
    }
}
