@extends('layouts.app')

@section('title', 'About Us')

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
    {{-- ========================== HEADER BAND ========================== --}}
    <section class="gg-cover text-white">
        <div class="gg-container py-14 sm:py-20">
            <x-ui.section-header level="1" light
                :eyebrow="__('ui.nav_about')"
                title="Honest advice, before you apply."
                lead="Global Gates Consultant helps families and professionals make informed visa decisions. We check your eligibility first, then build the strongest possible case." />
        </div>
    </section>

    {{-- ===================== PROOF, NOT PROMISES ===================== --}}
    <section class="gg-container py-14 sm:py-20">
        <div class="grid items-start gap-10 lg:grid-cols-2">
            <div>
                <x-ui.section-header
                    :eyebrow="__('ui.nav_why_no')"
                    :title="__('ui.trust_title')"
                    :lead="__('ui.trust_lead')" />

                <div class="reveal mt-8 space-y-5">
                    <x-ui.trust-badge icon="shield" :title="__('ui.trust_license')" :text="$site['license_number']" />
                    <x-ui.trust-badge icon="users" :title="__('ui.trust_team')" :text="__('ui.hero_trust_2')" />
                </div>

                <div class="reveal mt-8">
                    <x-ui.button variant="outline" :href="route('contact.create')" iconAfter="arrow-right">
                        {{ __('ui.nav_contact') }}
                    </x-ui.button>
                </div>
            </div>

            {{-- Why we may say no — a confident feature, not a caveat. --}}
            <div class="reveal rounded-2xl border border-white/10 bg-navy p-7 text-white shadow-e2 sm:p-9">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-white/10 text-gold-soft">
                        <x-icon name="warning" class="h-6 w-6" />
                    </span>
                    <h2 class="font-display text-xl font-extrabold">{{ __('ui.trust_why_no') }}</h2>
                </div>
                <ul class="mt-6 space-y-4 text-sm leading-relaxed text-slate-200">
                    <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />{{ __('ui.trust_why_no_1') }}</li>
                    <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />{{ __('ui.trust_why_no_2') }}</li>
                    <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />{{ __('ui.trust_why_no_3') }}</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- =========================== TEAM =========================== --}}
    <section class="bg-ice">
        <div class="gg-container py-14 sm:py-20">
            <x-ui.section-header align="center" :eyebrow="__('ui.nav_about')" :title="__('ui.trust_team')" />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($team as $member)
                    <div class="reveal card-lift p-6" style="transition-delay: {{ $loop->index * 70 }}ms">
                        {{-- Photo slot: square frame with the initial behind a passport-stamp ring. --}}
                        <div class="relative grid aspect-square w-full max-w-[9rem] place-items-center overflow-hidden rounded-2xl bg-ice ring-1 ring-line shadow-stamp">
                            <span class="absolute inset-2.5 rounded-xl border border-dashed border-gold/40" aria-hidden="true"></span>
                            <span class="font-display text-5xl font-extrabold text-royal/70">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                        </div>

                        <h3 class="mt-5 text-h3">{{ $member->name }}</h3>
                        <p class="mt-1 text-eyebrow uppercase text-royal">{{ $member->role }}</p>
                        @if ($member->bio)
                            <p class="mt-3 text-sm leading-relaxed text-muted">{{ $member->bio }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== LICENCE & REGISTRATION ==================== --}}
    <section class="gg-container py-14 sm:py-20">
        <div class="reveal card grid gap-6 p-7 sm:p-9 lg:grid-cols-[1fr_auto] lg:items-center">
            <div class="flex items-start gap-4">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-navy text-gold">
                    <x-icon name="shield" class="h-6 w-6" />
                </span>
                <div>
                    <p class="eyebrow">{{ __('ui.trust_license') }}</p>
                    <h2 class="mt-2 text-h3">{{ $site['license_number'] }}</h2>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-muted">
                        A registered consultancy. Our licence details are on file and can be shared on request.
                    </p>
                </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                <x-ui.button variant="outline" :href="route('contact.create')" iconAfter="arrow-right">
                    {{ __('ui.nav_contact') }}
                </x-ui.button>
                <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
                   data-gg-whatsapp="about" class="btn-whatsapp">
                    <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
                </a>
            </div>
        </div>
    </section>

    {{-- =========================== FAQ =========================== --}}
    <section class="bg-ice">
        <div class="gg-container-narrow py-14 sm:py-20">
            <x-ui.section-header align="center" :eyebrow="__('ui.nav_about')" :title="__('ui.program_faqs')" />

            <div class="mt-10 space-y-4">
                @foreach ($faqs as $faq)
                    <details class="reveal card group p-5" style="transition-delay: {{ $loop->index * 50 }}ms">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-bold text-navy [&::-webkit-details-marker]:hidden">
                            <span>{{ $faq->question }}</span>
                            <x-icon name="chevron-down" class="h-5 w-5 shrink-0 text-royal transition group-open:rotate-180" />
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-muted">{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endsection
