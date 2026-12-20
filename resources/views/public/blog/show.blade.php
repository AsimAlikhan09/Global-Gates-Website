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
    <x-site.page-hero :title="$post->title" :scene="$post->scene()" :crumbs="[__('ui.nav_blog') => route('blog.index')]">
        <p class="mt-5 text-slate-200">{{ $post->published_at?->translatedFormat('j F Y') }}@if (! empty($post->meta['author'])) · {{ $post->meta['author'] }}@endif</p>
    </x-site.page-hero>

    <article class="gg-container-narrow py-12 sm:py-16" dir="auto">
        @if ($post->excerpt)<p class="mb-6 font-display text-xl font-semibold leading-relaxed text-navy">{{ $post->excerpt }}</p>@endif
        <div class="prose-gg text-[17px] leading-8">{!! $post->body !!}</div>
        <a href="{{ route('blog.index') }}" class="link mt-6"><x-icon name="arrow-left" class="h-4 w-4 rtl-flip" />{{ __('site.guides_all') }}</a>
    </article>

    @if ($more->isNotEmpty())
        <section class="gg-container pb-16 sm:pb-20">
            <h2 class="text-3xl font-extrabold tracking-tight text-navy">{{ __('site.blog_more') }}</h2>
            <div class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($more as $next)<x-site.post-card :post="$next" :index="$loop->index" />@endforeach
            </div>
        </section>
    @endif

    <x-site.call scene="nz" location="blog" />
@endsection
