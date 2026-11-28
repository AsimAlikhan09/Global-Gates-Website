@extends('layouts.app')

@section('title', $post->title)

@section('og_type', 'article')

@section('meta_description', \Illuminate\Support\Str::limit($post->excerpt ?? strip_tags($post->body), 150))

@push('meta')
    <meta property="article:published_time" content="{{ $post->published_at?->toAtomString() }}">
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => \Illuminate\Support\Str::limit($post->excerpt ?? strip_tags($post->body), 150),
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $post->updated_at?->toAtomString(),
            'author' => ['@type' => 'Organization', 'name' => $post->meta['author'] ?? 'Global Gates Consultant'],
            'publisher' => ['@type' => 'Organization', 'name' => 'Global Gates Consultant'],
            'mainEntityOfPage' => url()->current(),
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Blog</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">{{ $post->title }}</h1>
            <p class="mt-4 text-sm text-slate-300">
                {{ $post->published_at?->format('F d, Y') }}
                @if (! empty($post->meta['author']))
                    &bull; {{ $post->meta['author'] }}
                @endif
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <article class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="space-y-4 text-base leading-relaxed text-ink">
                {!! $post->body !!}
            </div>
        </article>

        <div class="mt-8">
            <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-royal hover:text-navy">
                &larr; {{ __('ui.nav_blog') }}
            </a>
        </div>
    </section>
@endsection
