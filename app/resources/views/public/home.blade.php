@extends('layouts.app')

@section('meta_description', 'Know before you apply. Check your visa eligibility in 3 minutes, free — New Zealand, Ireland, Australia and the USA. No charges, no obligation.')

@section('content')
    {{-- ============================ HERO ============================ --}}
    <section class="gg-cover relative overflow-hidden text-white">
        <div class="pointer-events-none absolute inset-0 opacity-[0.35]"
             style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='72' height='72' fill='none' stroke='%23ffffff' stroke-opacity='.05'%3E%3Cpath d='M0 72 72 0'/%3E%3C/svg%3E&quot;)" aria-hidden="true"></div>

        <div class="gg-container relative grid items-center gap-12 py-16 lg:grid-cols-[1.05fr_0.95fr] lg:py-24">
            <div class="anim-fade-up">
                <span class="badge-gold">{{ __('ui.hero_eyebrow') }}</span>

                <h1 class="mt-6 font-display text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl">
                    {{ __('ui.hero_title') }}
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-200">{{ __('ui.hero_lead') }}</p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="#countries" class="btn-gold" data-gg="hero_cta">
                        <x-icon name="stamp" class="h-4 w-4" />
                        {{ __('ui.cta_check_free') }}
                    </a>
                    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
                       data-gg-whatsapp="hero" class="btn-ghost-light">
                        <x-icon name="whatsapp" class="h-5 w-5" />
                        {{ __('ui.cta_whatsapp') }}
                    </a>
                </div>

                <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-sm text-slate-200">
                    <li class="flex items-center gap-2">
                        <x-icon name="shield" class="h-4 w-4 shrink-0 text-gold" />{{ __('ui.hero_trust_1') }}
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="users" class="h-4 w-4 shrink-0 text-gold" />{{ __('ui.hero_trust_2') }}
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-4 w-4 shrink-0 text-gold" />{{ __('ui.hero_trust_3') }}
                    </li>
                </ul>
            </div>

            <div class="lg:justify-self-end">
                <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-4 sm:p-6">
                    <x-ui.route-line class="h-auto w-full" />
                    <p class="mt-3 text-center text-xs font-semibold uppercase tracking-[0.14em] text-gold-soft">
                        {{ __('ui.hero_route_caption') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ====================== DEPARTURE BOARD ====================== --}}
    <section id="countries" class="gg-container scroll-mt-24 py-16 sm:py-20">
        <x-ui.section-header :eyebrow="__('ui.nav_countries')" :title="__('ui.board_title')" :lead="__('ui.board_lead')" />

        <div class="mt-8 overflow-hidden rounded-2xl bg-navy shadow-e3">
            <div class="flex items-center gap-x-4 border-b border-white/10 bg-white/[0.06] px-4 py-3 text-[10px] font-semibold uppercase tracking-[0.14em] text-gold-soft sm:px-6">
                <span class="min-w-[3.6rem]">{{ __('ui.board_flight') }}</span>
                <span class="flex-1">{{ __('ui.board_destination') }}</span>
                <span class="hidden sm:block">{{ __('ui.board_programmes') }}</span>
            </div>

            @foreach ($countries as $country)
                <x-ui.departure-row
                    :code="$country->flag"
                    :destination="$country->name"
                    :meta="$country->summary"
                    :href="route('countries.show', $country->slug)"
                    :delay="$loop->index * 70" />
            @endforeach
        </div>
    </section>

    {{-- ======================= HOW IT WORKS ======================= --}}
    <section class="bg-ice">
        <div class="gg-container py-16 sm:py-20">
            <x-ui.section-header align="center" :eyebrow="__('ui.nav_services')" :title="__('ui.how_title')" />

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="reveal card-lift p-7">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                        <x-icon name="target" class="h-6 w-6" />
                    </span>
                    <p class="mt-5 font-display text-xs font-bold uppercase tracking-[0.14em] text-gold">01</p>
                    <h3 class="mt-1 text-h3">{{ __('ui.how_1_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('ui.how_1_text') }}</p>
                </div>
                <div class="reveal card-lift p-7" style="transition-delay:80ms">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                        <x-icon name="doc" class="h-6 w-6" />
                    </span>
                    <p class="mt-5 font-display text-xs font-bold uppercase tracking-[0.14em] text-gold">02</p>
                    <h3 class="mt-1 text-h3">{{ __('ui.how_2_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('ui.how_2_text') }}</p>
                </div>
                <div class="reveal card-lift p-7" style="transition-delay:160ms">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                        <x-icon name="stamp" class="h-6 w-6" />
                    </span>
                    <p class="mt-5 font-display text-xs font-bold uppercase tracking-[0.14em] text-gold">03</p>
                    <h3 class="mt-1 text-h3">{{ __('ui.how_3_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('ui.how_3_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== TRUST: PROOF-FIRST ==================== --}}
    <section class="gg-container py-16 sm:py-20">
        <div class="grid items-start gap-10 lg:grid-cols-2">
            <div>
                <x-ui.section-header :eyebrow="__('ui.nav_about')" :title="__('ui.trust_title')" :lead="__('ui.trust_lead')" />

                <div class="mt-8 space-y-5">
                    <x-ui.trust-badge icon="shield" :title="__('ui.trust_license')" :text="$site['license_number']" />
                    <x-ui.trust-badge icon="users" :title="__('ui.trust_team')" :text="__('ui.hero_trust_2')" />
                </div>

                <a href="{{ route('about') }}" class="btn-outline mt-8">
                    {{ __('ui.nav_about') }}
                    <x-icon name="arrow-right" class="h-4 w-4 rtl-flip" />
                </a>
            </div>

            <div class="rounded-2xl border border-line bg-navy p-7 text-white shadow-e2 sm:p-9">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-white/10 text-gold-soft">
                        <x-icon name="warning" class="h-6 w-6" />
                    </span>
                    <h3 class="font-display text-xl font-extrabold">{{ __('ui.trust_why_no') }}</h3>
                </div>
                <ul class="mt-6 space-y-4 text-sm leading-relaxed text-slate-200">
                    <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />{{ __('ui.trust_why_no_1') }}</li>
                    <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />{{ __('ui.trust_why_no_2') }}</li>
                    <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />{{ __('ui.trust_why_no_3') }}</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ======================== FINAL CTA ======================== --}}
    <section class="gg-container pb-16">
        <x-ui.ticket-card flush class="reveal">
            <div class="grid gap-6 p-7 sm:p-10 lg:grid-cols-[1.4fr_1fr] lg:items-center">
                <div>
                    <h2 class="text-2xl font-extrabold text-navy sm:text-3xl">{{ __('ui.eligibility_title') }}</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-muted">{{ __('ui.eligibility_lead') }}</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                    <a href="{{ route('home') }}#countries" class="btn-primary">{{ __('ui.cta_start_check') }}</a>
                    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
                       data-gg-whatsapp="footer_cta" class="btn-whatsapp">
                        <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
                    </a>
                </div>
            </div>
            <div class="perforation"></div>
            <p class="px-7 py-4 text-xs leading-relaxed text-muted sm:px-10">{{ __('ui.footer_disclaimer') }}</p>
        </x-ui.ticket-card>
    </section>
@endsection
