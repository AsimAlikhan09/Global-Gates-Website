@extends('layouts.app')

@section('title', $country->name)

@section('meta_description', \Illuminate\Support\Str::limit($country->summary, 150))

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $country->name, 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    @php $name = trans('site.places')[$country->flag] ?? $country->name; @endphp

    <x-site.page-hero :title="$name" :lead="$country->summary" :scene="$country->flag" />

    <section class="gg-container py-14 sm:py-20">
        <h2 class="text-3xl font-extrabold tracking-tight text-navy">{{ __('ui.country_programmes', ['country' => $name]) }}</h2>
        <p class="mt-3 text-body-lg text-muted">{{ __('site.country_programmes_lead') }}</p>

        <ul class="mt-8 space-y-5">
            @forelse ($country->programs as $program)
                <li class="programme-ticket">
                    <div class="flex items-center justify-center bg-navy px-6 py-4 font-display text-xl font-extrabold tracking-wide text-gold-soft sm:w-40" dir="ltr">{{ $program->code }}</div>
                    <div class="flex-1 p-6" dir="auto">
                        <h3 class="text-h3 text-navy">{{ $program->name }}</h3>
                        <p class="mt-1 leading-relaxed text-muted">{{ $program->summary }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 px-6 pb-6 sm:py-6 sm:ps-0">
                        <a href="{{ route('programs.show', $program->slug) }}" class="link" aria-label="{{ __('site.details') }}: {{ $program->name }}">{{ __('site.details') }}</a>
                        <a href="{{ route('eligibility.create', $program->slug) }}" class="btn-primary" aria-label="{{ __('ui.cta_check') }}: {{ $program->name }}">{{ __('ui.cta_check') }}</a>
                    </div>
                </li>
            @empty
                <li><x-ui.empty-state icon="plane" :title="__('site.stories_empty_text')" /></li>
            @endforelse
        </ul>

        <h2 class="mt-16 text-2xl font-extrabold tracking-tight text-navy">{{ __('site.other_gates') }}</h2>
        <div class="mt-6 grid max-w-2xl grid-cols-3 gap-4 border-b-4 border-navy sm:gap-8">
            @foreach ($destinations as $place)
                @continue($place->id === $country->id)
                <a href="{{ route('countries.show', $place->slug) }}" class="group relative flex h-44 items-end sm:h-60">
                    <x-site.gate :scene="$place->flag" class="h-[92%] w-full transition-all duration-300 ease-out group-hover:h-full">
                        <span class="absolute inset-x-0 bottom-0 bg-navy/80 px-1 py-2 text-center text-sm font-semibold text-white sm:text-base">{{ trans('site.places')[$place->flag] ?? $place->name }}</span>
                    </x-site.gate>
                </a>
            @endforeach
        </div>
    </section>
@endsection
