@extends('layouts.app')

@section('title', __('ui.nav_about'))

@section('meta_description', 'Global Gates Consultant helps families and professionals make informed visa decisions — eligibility first, then the strongest possible case.')

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
            ])->values(),
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <x-site.page-hero :title="__('site.about_title')" :lead="__('site.about_lead')" scene="pk" :overlap="config('app.sample_content')" />

    @if (config('app.sample_content'))
        <dl class="gg-container relative z-10 -mt-24">
            <div class="grid grid-cols-2 overflow-hidden rounded-2xl bg-white shadow-e3 lg:grid-cols-4">
                @foreach (__('site.about_figures') as [$figure, $label])
                    <div class="about-figure flex flex-col-reverse justify-end p-6 sm:p-8"><dt class="mt-2 text-muted">{{ $label }}</dt><dd class="font-display text-4xl font-extrabold tracking-tight text-navy sm:text-5xl">{{ $figure }}</dd></div>
                @endforeach
            </div>
        </dl>
    @endif

    <section class="gg-container grid items-center gap-12 py-14 sm:py-24 lg:grid-cols-2 lg:gap-20">
        <div>
            <h2 class="text-4xl font-extrabold leading-tight tracking-tight text-navy sm:text-5xl">{{ __('ui.trust_title') }}</h2>
            <p class="mt-5 max-w-lg text-body-lg text-muted">{{ __('ui.trust_lead') }}</p>
            <p class="mt-4 max-w-lg text-body-lg text-muted">{{ __('site.about_story') }}</p>
        </div>
        {{-- Our details, laid out like the documents we ask clients for --}}
        <div class="reveal overflow-hidden rounded-2xl bg-white shadow-e3">
            <div class="flex items-center gap-5 bg-navy p-6 text-white sm:p-8">
                <x-icon name="shield" class="h-12 w-12 shrink-0 text-gold-soft" />
                <div class="min-w-0">
                    <p class="text-sm text-slate-200">{{ __('ui.trust_license') }}</p>
                    <p class="break-words font-display text-xl font-extrabold sm:text-2xl">{{ $site['license_number'] }}</p>
                </div>
            </div>
            <dl class="grid gap-6 p-6 sm:grid-cols-2 sm:p-8">
                <div><dt class="text-sm text-muted">{{ __('ui.contact_office') }}</dt><dd class="mt-1 font-display font-bold text-navy">{{ $site['address'] }}</dd></div>
                <div><dt class="text-sm text-muted">{{ __('site.phone') }}</dt><dd class="mt-1 font-display font-bold text-navy"><span dir="ltr">{{ $site['phone'] }}</span></dd></div>
            </dl>
            <p class="border-t-2 border-dashed border-line px-6 py-5 text-sm text-muted sm:px-8">{{ __('site.licence_text') }}</p>
        </div>
    </section>

    @if (config('app.sample_content'))
        <section class="gg-container pb-16 sm:pb-24">
            <h2 class="text-3xl font-extrabold tracking-tight text-navy sm:text-5xl">{{ __('site.about_history') }}</h2>
            <ol class="about-route mt-12">
                @foreach (__('site.about_milestones') as [$year, $name, $text])
                    <li class="reveal" style="transition-delay: {{ $loop->index * 90 }}ms">
                        <span class="about-stop" aria-hidden="true">@if ($loop->last)<x-icon name="plane" class="h-5 w-5 rtl-flip" />@endif</span>
                        <p class="font-display text-3xl font-extrabold text-royal">{{ $year }}</p>
                        <h3 class="mt-1 font-display text-lg font-bold text-navy">{{ $name }}</h3>
                        <p class="mt-2 leading-relaxed text-muted">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </section>
    @endif

    <section class="relative isolate overflow-hidden bg-navy text-white">
        <div class="hero-photos" aria-hidden="true"><x-site.photo scene="us" lazy class="is-on" /></div>
        <div class="gg-container py-16 sm:py-24">
            <h2 class="text-3xl font-extrabold tracking-tight sm:text-5xl">{{ __('ui.trust_why_no') }}</h2>
            <ul class="mt-10 grid gap-5 sm:mt-14 md:grid-cols-3">
                @foreach (['warning' => 'trust_why_no_1', 'refresh' => 'trust_why_no_2', 'check' => 'trust_why_no_3'] as $icon => $reason)
                    <li class="reason-gate reveal" style="transition-delay: {{ $loop->index * 90 }}ms">
                        <x-icon :name="$icon" class="h-10 w-10 text-gold-soft" />
                        <p class="mt-5 font-display text-xl font-bold leading-snug sm:text-2xl">{{ __('ui.'.$reason) }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @if ($team->isNotEmpty())
        <section class="gg-container py-14 sm:py-24">
            <h2 class="max-w-xl text-3xl font-extrabold tracking-tight text-navy sm:text-5xl">{{ __('ui.trust_team') }}</h2>
            <ul class="mt-12 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($team as $member)
                    <li class="team-member reveal" style="transition-delay: {{ $loop->index * 70 }}ms">
                        <span class="gate h-64 w-full" aria-hidden="true">
                            @if ($member->photo)
                                <img src="{{ asset($member->photo) }}" alt="" loading="lazy" class="!object-top">
                            @else
                                <span class="absolute inset-0 grid place-items-center pt-6 font-display text-7xl font-extrabold text-gold-soft">{{ Str::upper(Str::substr($member->name, 0, 1)) }}</span>
                            @endif
                        </span>
                        <div class="mt-5" dir="auto">
                            <h3 class="text-h3 text-navy">{{ $member->name }}</h3>
                            <p class="text-sm font-semibold text-royal">{{ $member->role }}</p>
                            @if ($member->bio)<p class="mt-2 text-sm leading-relaxed text-muted">{{ $member->bio }}</p>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Visit the office --}}
    <section class="gg-container">
        <div class="grid overflow-hidden rounded-2xl bg-white shadow-e2 lg:grid-cols-2">
            <div class="relative min-h-[16rem] overflow-hidden"><img src="{{ asset('images/photos/pk-sm.webp') }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover"></div>
            <div class="p-7 sm:p-12">
                <h2 class="text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">{{ __('site.office_title') }}</h2>
                <p class="mt-4 flex items-center gap-3 text-ink"><x-icon name="pin" class="h-5 w-5 shrink-0 text-royal" />{{ $site['address'] }}</p>
                <dl class="mt-6 divide-y divide-line border-y border-line">
                    @foreach (__('site.office_hours') as $day => $hours)
                        <div class="flex justify-between gap-6 py-3"><dt class="text-muted">{{ $day }}</dt><dd class="font-semibold text-navy">{{ $hours }}</dd></div>
                    @endforeach
                </dl>
                <a href="{{ route('booking.create') }}" class="btn-primary mt-7">{{ __('ui.cta_book') }}</a>
            </div>
        </div>
    </section>

    <section class="gg-container-narrow py-14 sm:py-20">
        <h2 class="mb-7 text-3xl font-extrabold tracking-tight text-navy">{{ __('ui.program_faqs') }}</h2>
        <x-site.faqs :faqs="$faqs" />
    </section>

    <x-site.call scene="au" location="about" />
@endsection
