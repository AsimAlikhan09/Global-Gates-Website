{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc><changefreq>weekly</changefreq><priority>1.0</priority></url>
    <url><loc>{{ route('services') }}</loc><changefreq>monthly</changefreq><priority>0.7</priority></url>
    <url><loc>{{ route('about') }}</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>
    <url><loc>{{ route('stories.index') }}</loc><changefreq>weekly</changefreq><priority>0.7</priority></url>
    <url><loc>{{ route('blog.index') }}</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>
    <url><loc>{{ route('booking.create') }}</loc><changefreq>monthly</changefreq><priority>0.9</priority></url>
    <url><loc>{{ route('contact.create') }}</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>
    <url><loc>{{ route('legal.privacy') }}</loc><changefreq>yearly</changefreq><priority>0.3</priority></url>
    <url><loc>{{ route('legal.terms') }}</loc><changefreq>yearly</changefreq><priority>0.3</priority></url>
    <url><loc>{{ route('legal.disclaimer') }}</loc><changefreq>yearly</changefreq><priority>0.3</priority></url>
    @foreach ($countries as $country)
    <url><loc>{{ route('countries.show', $country->slug) }}</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>
    @endforeach
    @foreach ($programs as $program)
    <url><loc>{{ route('programs.show', $program->slug) }}</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>
    @endforeach
    @foreach ($posts as $post)
    <url><loc>{{ route('blog.show', $post->slug) }}</loc><lastmod>{{ $post->published_at?->toAtomString() }}</lastmod><changefreq>monthly</changefreq><priority>0.6</priority></url>
    @endforeach
</urlset>
