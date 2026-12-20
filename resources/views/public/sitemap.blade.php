{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
    <x-site.sitemap-url :path="route('home', absolute: false)" />
    <x-site.sitemap-url :path="route('services', absolute: false)" />
    <x-site.sitemap-url :path="route('about', absolute: false)" />
    <x-site.sitemap-url :path="route('stories.index', absolute: false)" />
    <x-site.sitemap-url :path="route('blog.index', absolute: false)" />
    <x-site.sitemap-url :path="route('booking.create', absolute: false)" />
    <x-site.sitemap-url :path="route('contact.create', absolute: false)" />
    <x-site.sitemap-url :path="route('tracker.index', absolute: false)" />
    <x-site.sitemap-url :path="route('legal.privacy', absolute: false)" />
    <x-site.sitemap-url :path="route('legal.terms', absolute: false)" />
    <x-site.sitemap-url :path="route('legal.disclaimer', absolute: false)" />
    @foreach ($services as $service)<x-site.sitemap-url :path="route('services.show', $service->slug, false)" :changed="$service->updated_at" />@endforeach
    @foreach ($countries as $country)<x-site.sitemap-url :path="route('countries.show', $country->slug, false)" :changed="$country->updated_at" />@endforeach
    @foreach ($programs as $program)<x-site.sitemap-url :path="route('programs.show', $program->slug, false)" :changed="$program->updated_at" /><x-site.sitemap-url :path="route('eligibility.create', $program->slug, false)" />@endforeach
    @foreach ($posts as $post)<x-site.sitemap-url :path="route('blog.show', $post->slug, false)" :changed="$post->updated_at" />@endforeach
</urlset>
