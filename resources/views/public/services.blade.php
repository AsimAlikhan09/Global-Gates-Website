@extends('layouts.app')

@section('title', 'Services')

@section('meta_description', 'Tourism, study visa, immigration and citizenship services. Eligibility-first guidance with honest verdicts and no visa guarantees.')

@section('content')
    {{-- ========================== HEADER BAND ========================== --}}
    <section class="gg-cover text-white">
        <div class="gg-container py-14 sm:py-20">
            <x-ui.section-header level="1" light
                :eyebrow="__('ui.nav_services')"
                title="What we help you with"
                lead="From short visits to long-term settlement, we guide you through every stage of the journey." />
        </div>
    </section>

    {{-- ========================= SERVICES ========================= --}}
    <section class="gg-container py-14 sm:py-20">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="reveal card-lift p-7">
                <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                    <x-icon name="map" class="h-6 w-6" />
                </span>
                <h3 class="mt-5 text-h3">Tourism</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">Visitor and family visas with a clean, complete document set.</p>
            </div>

            <div class="reveal card-lift p-7" style="transition-delay:80ms">
                <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                    <x-icon name="graduation" class="h-6 w-6" />
                </span>
                <h3 class="mt-5 text-h3">Study Visa</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">Admissions and student visa filing for recognised institutions.</p>
            </div>

            <div class="reveal card-lift p-7" style="transition-delay:160ms">
                <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                    <x-icon name="briefcase" class="h-6 w-6" />
                </span>
                <h3 class="mt-5 text-h3">Immigration</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">Skilled and employer-sponsored work visas and residency pathways.</p>
            </div>

            <div class="reveal card-lift p-7" style="transition-delay:240ms">
                <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                    <x-icon name="passport" class="h-6 w-6" />
                </span>
                <h3 class="mt-5 text-h3">Citizenship</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">Naturalisation and citizenship eligibility guidance.</p>
            </div>
        </div>
    </section>

    {{-- ======================== HOW WE WORK ======================== --}}
    <section class="bg-ice">
        <div class="gg-container py-14 sm:py-20">
            <x-ui.section-header align="center" :eyebrow="__('ui.nav_services')" :title="__('ui.how_title')" />

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="reveal card-lift p-7">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                        <x-icon name="target" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-h3">{{ __('ui.how_1_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('ui.how_1_text') }}</p>
                </div>
                <div class="reveal card-lift p-7" style="transition-delay:80ms">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                        <x-icon name="doc" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-h3">{{ __('ui.how_2_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('ui.how_2_text') }}</p>
                </div>
                <div class="reveal card-lift p-7" style="transition-delay:160ms">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-navy text-gold">
                        <x-icon name="stamp" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-h3">{{ __('ui.how_3_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('ui.how_3_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================= FINAL CTA ========================= --}}
    <section class="gg-container py-14 sm:pb-20">
        <x-ui.ticket-card flush class="reveal">
            <div class="grid gap-6 p-7 sm:p-10 lg:grid-cols-[1.4fr_1fr] lg:items-center">
                <div>
                    <h2 class="text-2xl font-extrabold text-navy sm:text-3xl">Ready when you are</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-muted">
                        Check your eligibility free, or book a consultation and speak to a named consultant. We will tell you honestly if it is worth applying.
                    </p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                    <x-ui.button variant="primary" :href="route('booking.create')" icon="calendar">{{ __('ui.cta_book') }}</x-ui.button>
                    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
                       data-gg-whatsapp="services" class="btn-whatsapp">
                        <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
                    </a>
                </div>
            </div>
            <div class="perforation"></div>
            <p class="px-7 py-4 text-xs leading-relaxed text-muted sm:px-10">{{ __('ui.footer_disclaimer') }}</p>
        </x-ui.ticket-card>
    </section>
@endsection
