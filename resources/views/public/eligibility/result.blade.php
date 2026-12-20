@extends('layouts.app')

@section('title', __('ui.result_title'))
@section('robots', 'noindex')

@section('content')
    @php
        $band = $lead->band->value;
        $answers = $lead->answers ?? [];
        $optionLabels = trans('site.options');
        $shortLabels = trans('site.fields_short');
        $bandLabel = __('ui.band_'.$band);
        $whatsapp = 'https://wa.me/'.$site['whatsapp'].'?text='.urlencode(
            "Hi Global Gates, my eligibility result for {$program->name} is: {$bandLabel} (score {$lead->score})."
        );
    @endphp

    <section class="relative isolate overflow-hidden bg-navy text-white">
        <div class="hero-photos" aria-hidden="true"><x-site.photo :scene="$program->country->flag" class="is-on" /></div>
        <div class="gg-container-narrow pb-40 pt-12 sm:pt-16">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl">{{ __('ui.result_title') }}</h1>
            <p class="mt-3 text-body-lg text-slate-200" dir="auto">{{ $program->name }}</p>
        </div>
    </section>

    <div class="gg-container-narrow relative -mt-28 pb-16 sm:pb-24">
        <section class="rounded-2xl bg-white shadow-e3">
            <div class="grid items-center gap-8 p-7 sm:grid-cols-[1fr_auto] sm:p-10">
                <div>
                    <p class="font-display text-2xl font-extrabold text-navy">{{ __('ui.band_'.$band.'_note') }}</p>
                    <p class="mt-3 leading-relaxed text-muted">{{ __('ui.result_'.$band.'_text') }}</p>
                    <div class="mt-6 flex items-center gap-4">
                        <div class="h-2.5 flex-1 overflow-hidden rounded-full bg-line"><div class="h-full rounded-full bg-gold" style="width: {{ (int) $lead->score }}%"></div></div>
                        <p class="text-sm text-muted"><span class="num font-display text-xl font-extrabold text-navy">{{ (int) $lead->score }}</span> / 100</p>
                    </div>
                </div>
                <x-ui.stamp :band="$band" size="lg" class="justify-self-center" />
            </div>

            @if ($form)
                <div class="border-t-2 border-dashed border-line p-7 sm:p-10">
                    <h2 class="font-display text-xl font-bold text-navy">{{ __('site.breakdown_title') }}</h2>
                    <ul class="mt-4 divide-y divide-line">
                        @foreach ($form->fields as $field)
                            @php
                                $answer = $answers[$field->key] ?? null;
                                $helps = $answer !== null && in_array($answer, $field->rules['qualifying'] ?? [], true);
                            @endphp
                            <li class="flex items-center gap-4 py-3.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full {{ $helps ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}"><x-icon :name="$helps ? 'check' : 'warning'" class="h-4 w-4" stroke="2.25" /></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-semibold text-navy">{{ $shortLabels[$field->key] ?? $field->label }}</span>
                                    <span class="block text-sm text-muted">{{ $answer ? ($optionLabels[$answer] ?? Str::headline($answer)) : __('ui.not_sure') }}</span>
                                </span>
                                <span class="text-sm font-semibold {{ $helps ? 'text-emerald-700' : 'text-amber-800' }}">{{ $helps ? __('site.breakdown_good') : __('site.breakdown_fix') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-b-2xl bg-ice p-7 sm:p-10">
                <h2 class="font-display text-xl font-bold text-navy">{{ __('ui.result_next_title') }}</h2>
                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <a href="{{ route('booking.create', ['program' => $program->id]) }}" class="btn-primary">{{ __('ui.result_book') }}</a>
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" data-gg-whatsapp="result" class="btn-whatsapp"><x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.result_whatsapp') }}</a>
                    @if (! empty($program->checklist))<a href="{{ route('programs.show', $program->slug) }}#checklist" class="btn-outline">{{ __('ui.result_checklist') }}</a>@endif
                </div>
                <p class="mt-6 text-sm leading-relaxed text-muted">{{ __('ui.footer_disclaimer') }}</p>
            </div>
        </section>
    </div>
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
