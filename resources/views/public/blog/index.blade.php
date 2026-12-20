@extends('layouts.app')

@section('title', 'Blog')

@section('meta_description', 'Visa guides and updates for Pakistanis — AEWV, Ireland CSEP, Australia 189/190/491 and USA EB-2 NIW. Practical advice on documents and timelines.')

@section('content')
    {{-- ========================== HEADER BAND ========================== --}}
    <section class="gg-cover text-white">
        <div class="gg-container py-14 sm:py-20">
            <x-ui.section-header level="1" light
                :eyebrow="__('ui.nav_blog')"
                :title="__('ui.blog_title')"
                :lead="__('ui.blog_lead')" />
        </div>
    </section>

    <section class="gg-container py-14 sm:py-20">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}"
                   class="reveal card-lift group flex flex-col p-6" style="transition-delay: {{ $loop->index * 70 }}ms">
                    <p class="eyebrow flex items-center gap-1.5">
                        <x-icon name="calendar" class="h-3.5 w-3.5" />
                        {{ $post->published_at?->format('M d, Y') }}
                    </p>

                    <h2 class="mt-3 text-h3 transition group-hover:text-royal">{{ $post->title }}</h2>
                    <p class="mt-2 flex-1 text-sm leading-relaxed text-muted">{{ $post->excerpt }}</p>

                    <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-royal">
                        {{ __('ui.read_more') }}
                        <x-icon name="arrow-right" class="h-4 w-4 rtl-flip transition group-hover:translate-x-0.5" />
                    </span>
                </a>
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-ui.empty-state icon="doc" title="No articles yet" text="Guides and updates are on the way. Please check back soon." />
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
