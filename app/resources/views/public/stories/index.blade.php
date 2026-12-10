@extends('layouts.app')

@section('title', 'Success Stories')

@section('meta_description', 'Real visa and immigration success stories from Global Gates clients, published with consent. New Zealand, Ireland, Australia and the USA.')

@section('content')
    {{-- ========================== HEADER BAND ========================== --}}
    <section class="gg-cover text-white">
        <div class="gg-container py-14 sm:py-20">
            <x-ui.section-header level="1" light
                :eyebrow="__('ui.nav_stories')"
                :title="__('ui.stories_title')"
                :lead="__('ui.stories_lead')" />
        </div>
    </section>

    <section class="gg-container py-14 sm:py-20">
        <p class="reveal flex items-center gap-2 text-sm font-semibold text-emerald-700">
            <x-icon name="check" class="h-4 w-4 shrink-0" />
            Published with consent. Names are shortened to protect privacy.
        </p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($stories as $story)
                <article class="reveal card-lift flex flex-col p-6" style="transition-delay: {{ $loop->index * 70 }}ms">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($story->country_name)
                            <x-ui.badge variant="ice" icon="pin">{{ $story->country_name }}</x-ui.badge>
                        @endif
                        @if ($story->program_name)
                            <x-ui.badge variant="slate" icon="route">{{ $story->program_name }}</x-ui.badge>
                        @endif
                    </div>

                    <h2 class="mt-4 text-h3">{{ $story->name }}</h2>
                    <p class="mt-2 flex-1 text-sm leading-relaxed text-muted">{{ $story->summary }}</p>

                    <p class="mt-5 flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                        <x-icon name="check" class="h-3.5 w-3.5 shrink-0" />
                        Shared with consent
                    </p>
                </article>
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-ui.empty-state icon="route" title="No stories yet" text="We are preparing new journeys to share. Please check back soon." />
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $stories->links() }}
        </div>
    </section>
@endsection
