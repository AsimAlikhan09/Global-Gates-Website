@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title)

@section('og_image', asset($post->cover ?: 'images/photos/'.$post->scene().'.webp'))

@if ($preview ?? false) @section('robots', 'noindex,nofollow') @endif

@section('og_type', 'article')

@section('meta_description', \Illuminate\Support\Str::limit($post->meta_description ?: $post->excerpt ?: strip_tags($post->body), 155))

@push('meta')
    <meta property="article:published_time" content="{{ $post->published_at?->toAtomString() }}">
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'image' => asset($post->cover ?: 'images/photos/'.$post->scene().'.webp'),
            'articleSection' => $post->category,
            'inLanguage' => 'en',
            'description' => \Illuminate\Support\Str::limit($post->excerpt ?? strip_tags($post->body), 150),
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $post->updated_at?->toAtomString(),
            'author' => ['@type' => isset($post->meta['author']) ? 'Person' : 'Organization', 'name' => $post->author()],
            'publisher' => ['@type' => 'Organization', 'name' => 'Global Gates Consultant'],
            'mainEntityOfPage' => url()->current(),
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
    <x-site.breadcrumbs :items="[__('ui.nav_blog') => route('blog.index'), $post->title => url()->current()]" />
@endpush

@php
    $author = $post->meta['author'] ?? null;
    $minutes = max(1, (int) ceil(preg_match_all('/\S+/u', strip_tags($post->body)) / 200));
    $next = $more->first();
@endphp

@section('content')
<div x-data="{ p: 0, read() {
        const end = this.$refs.article.getBoundingClientRect().bottom + window.scrollY - window.innerHeight;
        this.p = Math.min(1, window.scrollY / Math.max(end, 240));
        this.$refs.bar.style.setProperty('--p', this.p);
     } }" x-init="read()" @scroll.window.passive="read()" @resize.window.passive="read()">
    @if ($preview ?? false)
        <p class="bg-gold-soft px-4 py-3 text-center font-semibold text-navy">Preview. {{ $post->published_at?->isPast() ? 'This article is published.' : ($post->published_at ? 'It goes live on '.$post->published_at->timezone('Asia/Karachi')->format('j F Y, H:i').'.' : 'This is a draft, only your office can see it.') }}</p>
    @endif
    {{-- How far through the guide the reader is --}}
    <div x-ref="bar" class="read-bar" aria-hidden="true"><i></i><span><x-icon name="plane" class="h-4 w-4 rtl-flip" /></span></div>

    <section class="read-cover">
        <div class="hero-photos" aria-hidden="true"><x-site.photo :scene="$post->scene()" :src="$post->cover" class="is-on" /></div>
        <div class="gg-container flex min-h-[32rem] flex-col justify-end pb-36 pt-10 sm:min-h-[38rem] sm:pb-44">
            <a href="{{ route('blog.index') }}" class="mb-auto inline-flex min-h-[44px] items-center gap-2 self-start text-sm font-semibold text-white hover:text-gold-soft"><x-icon name="arrow-left" class="h-4 w-4 rtl-flip" />{{ __('site.guides_all') }}</a>
            @if ($post->category)<a href="{{ route('blog.index', ['category' => $post->category]) }}" class="mb-4 inline-flex min-h-[36px] items-center self-start rounded-full bg-gold-soft px-4 text-sm font-bold text-navy">{{ $post->category }}</a>@endif
            <h1 class="anim-fade-up max-w-4xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl lg:leading-[1.06]" dir="auto">{{ $post->title }}</h1>
            <p class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 text-slate-100">
                @if ($author)<span class="inline-flex items-center gap-2.5 font-semibold text-white"><span class="grid h-9 w-9 place-items-center rounded-full bg-gold-soft font-display font-extrabold text-navy" aria-hidden="true">{{ Str::upper(Str::substr($author, 0, 1)) }}</span>{{ $author }}</span>@endif
                <span class="inline-flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4" />{{ $post->published_at?->translatedFormat('j F Y') }}</span>
                <span class="inline-flex items-center gap-2"><x-icon name="clock" class="h-4 w-4" />{{ __('site.blog_minutes', ['count' => $minutes]) }}</span>
            </p>
        </div>
    </section>

    <div class="gg-container relative z-10 -mt-24 grid items-start gap-6 pb-16 sm:-mt-28 sm:pb-24 lg:grid-cols-[minmax(0,1fr)_21rem] lg:gap-8">
        <article x-ref="article" class="rounded-2xl bg-white p-6 shadow-e2 sm:p-10 lg:p-14" dir="auto">
            @if ($post->excerpt)<p class="read-lead">{{ $post->excerpt }}</p>@endif
            <div class="prose-gg prose-read">{!! $post->body !!}</div>
            <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-line pt-6" x-data="{ copied: false }">
                <span class="me-2 font-semibold text-navy">{{ __('site.blog_share') }}</span>
                <a href="https://wa.me/?text={{ rawurlencode($post->title.' '.url()->current()) }}" target="_blank" rel="noopener" class="read-share"><x-icon name="whatsapp" class="h-5 w-5" />WhatsApp</a>
                <button type="button" class="read-share" @click="navigator.clipboard && navigator.clipboard.writeText(location.href).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"><x-icon name="doc" class="h-4 w-4" /><span aria-live="polite" x-text="copied ? @js(__('site.blog_copied')) : @js(__('site.blog_copy'))">{{ __('site.blog_copy') }}</span></button>
            </div>
        </article>

        {{-- Boarding pass to the eligibility check --}}
        <aside class="read-pass lg:sticky lg:top-28">
            <div class="p-6 sm:p-7">
                <p class="flex items-center gap-3 font-display text-lg font-extrabold text-white"><span>{{ __('site.pass_from') }}</span><span class="read-pass-line" aria-hidden="true"><x-icon name="plane" class="h-5 w-5 rtl-flip" /></span><span>{{ __('site.pass_to') }}</span></p>
                <p class="mt-6 font-display text-2xl font-extrabold leading-tight text-white">{{ __('site.pass_title') }}</p>
                <p class="mt-2 text-slate-200">{{ __('site.pass_text') }}</p>
            </div>
            <div class="read-pass-tear p-6 sm:p-7">
                <a href="{{ route('home') }}#check" class="btn-gold w-full">{{ __('site.start_check') }}</a>
                <a href="{{ route('booking.create') }}" class="btn-ghost-light mt-3 w-full">{{ __('ui.cta_book') }}</a>
            </div>
        </aside>
    </div>

    @if ($next)
        <a href="{{ route('blog.show', $next->slug) }}" class="read-next">
            <div class="hero-photos" aria-hidden="true"><x-site.photo :scene="$next->scene()" :src="$next->cover" lazy class="is-on" /></div>
            <div class="gg-container flex min-h-[24rem] flex-col justify-end py-12 sm:min-h-[28rem] sm:py-16">
                <p class="font-semibold text-gold-soft">{{ __('site.blog_more') }}</p>
                <h2 class="mt-3 max-w-3xl text-balance text-3xl font-extrabold tracking-tight sm:text-5xl" dir="auto">{{ $next->title }}</h2>
                @if ($next->excerpt)<p class="mt-4 max-w-xl text-body-lg text-slate-100" dir="auto">{{ $next->excerpt }}</p>@endif
                <span class="mt-6 inline-flex items-center gap-2 font-semibold">{{ __('site.blog_read') }}<x-icon name="arrow-right" class="read-next-arrow h-5 w-5 rtl-flip" /></span>
            </div>
        </a>
    @endif

    @if ($more->count() > 1)
        <section class="gg-container py-16 sm:py-20">
            <div class="grid gap-8 md:grid-cols-2">
                @foreach ($more->skip(1) as $other)<x-site.post-card :post="$other" :index="$loop->index" />@endforeach
            </div>
        </section>
    @endif
</div>
@endsection
