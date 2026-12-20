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
    {{-- ========================== HEADER BAND ========================== --}}
    <section class="gg-cover text-white">
        <div class="gg-container-narrow py-12 sm:py-16">
            <p class="eyebrow-light">{{ __('ui.nav_blog') }}</p>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $post->title }}</h1>

            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-300">
                <span class="inline-flex items-center gap-1.5">
                    <x-icon name="calendar" class="h-4 w-4 text-gold" />{{ $post->published_at?->format('F d, Y') }}
                </span>
                @if (! empty($post->meta['author']))
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="users" class="h-4 w-4 text-gold" />{{ $post->meta['author'] }}
                    </span>
                @endif
            </div>
        </div>
    </section>

    <section class="gg-container-narrow py-10 sm:py-14">
        <x-ui.breadcrumb
            class="[&_a]:text-royal [&_a:hover]:text-navy"
            :items="[
                ['label' => __('ui.nav_home'), 'url' => route('home')],
                ['label' => __('ui.nav_blog'), 'url' => route('blog.index')],
                ['label' => $post->title],
            ]" />

        <article class="card mt-6 p-6 sm:p-9">
            <div class="prose-gg">
                {!! $post->body !!}
            </div>
        </article>

        <div class="mt-6">
            <a href="{{ route('blog.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-royal transition hover:text-navy">
                <x-icon name="arrow-left" class="h-4 w-4 rtl-flip" />{{ __('ui.nav_blog') }}
            </a>
        </div>

        {{-- ========================= CTA BLOCK ========================= --}}
        <div class="mt-10">
            <x-ui.ticket-card flush class="reveal">
                <div class="grid gap-6 p-7 sm:p-9 lg:grid-cols-[1.4fr_1fr] lg:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold text-navy">Questions about your own case?</h2>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-muted">
                            Check your eligibility free, or ask us directly. We answer honestly — even when the answer is to wait.
                        </p>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                        <a href="{{ route('home') }}#countries" class="btn-primary">
                            <x-icon name="stamp" class="h-4 w-4" />{{ __('ui.cta_check') }}
                        </a>
                        <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
                           data-gg-whatsapp="blog" class="btn-whatsapp">
                            <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
                        </a>
                    </div>
                </div>
                <div class="perforation"></div>
                <p class="px-7 py-4 text-xs leading-relaxed text-muted sm:px-9">{{ __('ui.footer_disclaimer') }}</p>
            </x-ui.ticket-card>
        </div>
    </section>
@endsection
