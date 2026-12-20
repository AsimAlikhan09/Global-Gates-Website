@extends('layouts.app')

@section('title', __('ui.nav_stories'))

@section('meta_description', 'Real visa and immigration success stories from Global Gates clients, published with consent. New Zealand, Ireland, Australia and the USA.')

@section('content')
    <x-site.page-hero :title="__('ui.stories_title')" :lead="__('ui.stories_lead')" scene="au" />

    <section class="gg-container py-14 sm:py-20">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($stories as $story)
                <article class="reveal flex flex-col rounded-2xl bg-white shadow-e2" style="transition-delay: {{ $loop->index % 3 * 70 }}ms">
                    <div class="flex items-end gap-4 border-b-2 border-dashed border-line px-6 pt-6">
                        <x-site.gate :scene="$story->country_flag" class="h-24 w-[4.75rem] shrink-0" />
                        <div class="min-w-0 pb-4">
                            <h2 class="text-h3 text-navy">{{ $story->name }}</h2>
                            <p class="text-sm font-semibold text-royal">{{ trans('site.places')[$story->country_flag] ?? $story->country_name }}</p>
                        </div>
                    </div>
                    <div class="flex-1 p-6" dir="auto">
                        <p class="leading-relaxed text-ink">{{ $story->summary }}</p>
                        @if ($story->program_name)<p class="mt-3 text-sm text-muted">{{ $story->program_name }}</p>@endif
                    </div>
                </article>
            @empty
                <div class="sm:col-span-2 lg:col-span-3"><x-ui.empty-state icon="route" :title="__('site.stories_empty')" :text="__('site.stories_empty_text')" /></div>
            @endforelse
        </div>
        <div class="mt-10">{{ $stories->links() }}</div>
    </section>

    <x-site.call scene="nz" location="stories" />
@endsection
