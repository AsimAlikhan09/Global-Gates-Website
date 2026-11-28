@extends('layouts.app')

@section('title', 'Success Stories')

@section('meta_description', 'Real visa and immigration success stories from Global Gates clients, published with consent. New Zealand, Ireland, Australia and the USA.')

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Success Stories</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">Real journeys, shared with consent</h1>
            <p class="mt-4 max-w-2xl text-slate-200">
                Every story below is published with the client's permission. Names are shortened to protect privacy.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($stories as $story)
                <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-2">
                        @if ($story->country_name)
                            <span class="inline-flex rounded-md bg-ice px-2 py-1 text-xs font-bold uppercase tracking-wide text-royal">{{ $story->country_name }}</span>
                        @endif
                        @if ($story->program_name)
                            <span class="text-xs font-semibold text-muted">{{ $story->program_name }}</span>
                        @endif
                    </div>
                    <h3 class="mt-4 font-display text-lg font-bold text-navy">{{ $story->name }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ $story->summary }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $stories->links() }}
        </div>
    </section>
@endsection
