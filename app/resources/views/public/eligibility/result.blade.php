@extends('layouts.app')

@section('title', __('ui.result_title'))

@section('content')
    @php
        $band = $lead->band->value;
        $bandLabel = __('ui.band_'.$band);
        $whatsapp = 'https://wa.me/'.$site['whatsapp'].'?text='.urlencode(
            "Hi Global Gates, my eligibility result for {$program->name} is: {$bandLabel} (score {$lead->score})."
        );
    @endphp

    <section class="gg-container-narrow py-12 sm:py-16">
        <p class="eyebrow">{{ __('ui.result_eyebrow') }}</p>
        <h1 class="mt-3 text-3xl font-extrabold text-navy sm:text-4xl">{{ __('ui.result_title') }}</h1>

        {{-- Boarding pass --}}
        <x-ui.ticket-card flush class="mt-8 reveal">
            <div class="grid gap-8 p-7 sm:p-10 lg:grid-cols-[1fr_auto] lg:items-center">
                <div>
                    <p class="text-eyebrow uppercase text-gold">{{ $program->country->name }}</p>
                    <p class="mt-1 font-display text-2xl font-extrabold text-navy">{{ $program->name }}</p>

                    <dl class="mt-6 grid grid-cols-2 gap-4 text-sm sm:max-w-md">
                        <div>
                            <dt class="text-xs uppercase tracking-wider text-muted">Flight</dt>
                            <dd class="mt-0.5 font-display font-bold text-navy">{{ $program->code }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wider text-muted">{{ __('ui.result_score') }}</dt>
                            <dd class="mt-0.5 font-display font-bold text-navy"><span class="num">{{ $lead->score }}</span> / 100</dd>
                        </div>
                    </dl>

                    <div class="mt-6 h-2 w-full max-w-md overflow-hidden rounded-full bg-line">
                        <div class="h-full rounded-full anim-fade-up" style="width: {{ (int) $lead->score }}%; background-image: var(--gg-brass)"></div>
                    </div>

                    <p class="mt-5 text-sm font-semibold text-navy">{{ __('ui.band_'.$band.'_note') }}</p>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-muted">{{ __('ui.result_'.$band.'_text') }}</p>
                </div>

                <div class="flex justify-center lg:justify-end">
                    <x-ui.stamp :band="$band" size="lg" />
                </div>
            </div>

            <div class="perforation"></div>
            <p class="px-7 py-4 text-xs leading-relaxed text-muted sm:px-10">{{ __('ui.footer_disclaimer') }}</p>
        </x-ui.ticket-card>

        {{-- Next three options --}}
        <h2 class="mt-12 text-h2 text-navy">{{ __('ui.result_next_title') }}</h2>
        <div class="mt-6 grid gap-5 md:grid-cols-3">
            <div class="card-lift flex flex-col p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                    <x-icon name="whatsapp" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 text-h3">{{ __('ui.result_whatsapp') }}</h3>
                <p class="mt-2 flex-1 text-sm text-muted">{{ __('ui.cta_whatsapp') }}</p>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" data-gg-whatsapp="result"
                   class="btn-whatsapp mt-5">{{ __('ui.result_whatsapp') }}</a>
            </div>

            <div class="card-lift flex flex-col p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ice text-royal">
                    <x-icon name="calendar" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 text-h3">{{ __('ui.result_book') }}</h3>
                <p class="mt-2 flex-1 text-sm text-muted">{{ __('ui.booking_lead') }}</p>
                <a href="{{ route('booking.create') }}" class="btn-primary mt-5">{{ __('ui.result_book') }}</a>
            </div>

            <div class="card-lift flex flex-col p-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ice text-royal">
                    <x-icon name="doc" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 text-h3">{{ __('ui.result_checklist') }}</h3>
                <p class="mt-2 flex-1 text-sm text-muted">{{ __('ui.program_checklist_lead') }}</p>
                <a href="{{ route('programs.show', $program->slug) }}#checklist" class="btn-outline mt-5">{{ __('ui.result_checklist') }}</a>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-4 text-sm">
            <x-ui.trust-badge icon="shield" :title="__('ui.trust_license')" :text="$site['license_number']" />
        </div>

        <div class="mt-8">
            <a href="{{ route('programs.show', $program->slug) }}" class="text-sm font-semibold text-royal hover:text-navy">
                &larr; {{ __('ui.result_back') }}
            </a>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.ggTrack) {
                window.ggTrack('eligibility_completed', { program: '{{ $program->slug }}', band: '{{ $band }}', score: {{ (int) $lead->score }} });
            }
        });
    </script>
@endpush
