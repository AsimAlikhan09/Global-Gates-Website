@extends('layouts.app')

@php $category = request()->query('category'); @endphp

@section('title', $category ?: __('site.blog_meta_title'))

@section('canonical', url()->current().($category ? '?category='.rawurlencode($category) : '').($posts->onFirstPage() ? '' : ($category ? '&' : '?').'page='.$posts->currentPage()))

@section('meta_description', __('site.blog_meta'))

@section('content')
    <x-site.page-hero :title="__('ui.blog_title')" :lead="__('ui.blog_lead')" scene="ie" overlap />

    @php $lead = $posts->onFirstPage() ? $posts->first() : null; @endphp
    <section class="gg-container pb-16 sm:pb-24 {{ $lead ? '' : 'pt-14' }}">
        @if ($categories->isNotEmpty())
            <nav class="chips {{ $lead ? 'relative z-10 -mt-36 mb-[8.5rem]' : 'mb-8' }}" aria-label="{{ __('site.blog_topics') }}">
                <a href="{{ route('blog.index') }}" @if (! $category) aria-current="page" @endif>{{ __('site.blog_all') }}</a>
                @foreach ($categories as $name)<a href="{{ route('blog.index', ['category' => $name]) }}" @if ($category === $name) aria-current="page" @endif>{{ $name }}</a>@endforeach
            </nav>
        @endif
        @if ($lead)
            <a href="{{ route('blog.show', $lead->slug) }}" class="post-lead group">
                <span class="relative block min-h-[15rem] overflow-hidden"><x-site.photo :scene="$lead->scene()" :src="$lead->cover" class="post-lead-photo" /></span>
                <span class="flex flex-col justify-center p-6 sm:p-10" dir="auto">
                    <span class="text-sm text-muted">{{ $lead->published_at?->translatedFormat('j F Y') }}@if ($lead->category)<span class="ms-3 font-semibold text-royal">{{ $lead->category }}</span>@endif</span>
                    <span class="mt-2 font-display text-2xl font-extrabold leading-tight tracking-tight text-navy sm:text-4xl" role="heading" aria-level="2">{{ $lead->title }}</span>
                    <span class="mt-4 text-body-lg text-muted">{{ $lead->excerpt }}</span>
                    <span class="btn-primary mt-7 self-start">{{ __('site.blog_read') }}</span>
                </span>
            </a>
        @endif
        <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                @continue($lead && $loop->first)
                <x-site.post-card :post="$post" :index="$loop->index" />
            @empty
                <div class="sm:col-span-2 lg:col-span-3"><x-ui.empty-state icon="doc" :title="__('site.blog_empty')" :text="__('site.blog_empty_text')" /></div>
            @endforelse
        </div>
        <div class="mt-10">{{ $posts->links() }}</div>
    </section>

    <x-site.call scene="us" location="blog" />
@endsection
