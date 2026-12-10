@extends('layouts.app')

@section('title', __('ui.eligibility_title'))

@section('content')
    @php $total = $form->fields->count(); @endphp

    <section class="gg-cover text-white">
        <div class="gg-container-narrow py-12 sm:py-14">
            <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.14em] text-gold-soft">
                <x-icon name="passport" class="h-4 w-4" />
                <span>{{ $program->country->name }} · {{ $program->code }}</span>
            </p>
            <h1 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">{{ $program->name }}</h1>
            <p class="mt-3 max-w-2xl text-slate-200">{{ __('ui.eligibility_lead') }}</p>
        </div>
    </section>

    <section class="gg-container-narrow py-10 sm:py-14">
        <noscript><style>[x-cloak]{display:block !important}</style></noscript>

        <form method="POST" action="{{ route('eligibility.store', $program->slug) }}"
              x-data="{
                  step: 0,
                  contact: {{ $total }},
                  get progress() { return Math.round((this.step / (this.contact || 1)) * 100) },
                  get stage() { return Math.min(3, Math.floor((this.step / (this.contact || 1)) * 4)) },
                  next() { if (this.step < this.contact) { this.step++ } },
                  back() { if (this.step > 0) { this.step-- } }
              }"
              class="ticket overflow-hidden">
            @csrf

            {{-- Boarding-pass header: flight stages --}}
            <div class="bg-navy px-6 py-5 text-white sm:px-8">
                <div class="flex items-center justify-between gap-3 text-[10px] font-semibold uppercase tracking-[0.14em]">
                    <span :class="stage >= 0 ? 'text-gold' : 'text-white/40'">{{ __('ui.eligibility_stage_checkin') }}</span>
                    <span :class="stage >= 1 ? 'text-gold' : 'text-white/40'">{{ __('ui.eligibility_stage_boarding') }}</span>
                    <span :class="stage >= 2 ? 'text-gold' : 'text-white/40'">{{ __('ui.eligibility_stage_inflight') }}</span>
                    <span :class="stage >= 3 ? 'text-gold' : 'text-white/40'">{{ __('ui.eligibility_stage_arrival') }}</span>
                </div>
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-white/15">
                    <div class="h-full rounded-full transition-[width] duration-500 ease-out"
                         :style="'width:' + progress + '%'" style="background-image: var(--gg-brass)"></div>
                </div>
                <p class="mt-3 text-xs font-semibold uppercase tracking-[0.14em] text-sky-soft" aria-live="polite"
                   x-text="'{{ __('ui.eligibility_step_of', ['current' => '__C__', 'total' => '__T__']) }}'.replace('__C__', step + 1).replace('__T__', contact)"></p>
            </div>

            @if ($errors->any())
                <div class="px-6 pt-6 sm:px-8">
                    <x-ui.alert variant="error" icon="warning">{{ $errors->first() }}</x-ui.alert>
                </div>
            @endif

            {{-- One question per screen --}}
            @foreach ($form->fields as $index => $field)
                <div x-show="step === {{ $index }}" x-cloak class="px-6 py-8 sm:px-8">
                    <h2 class="font-display text-xl font-bold text-navy sm:text-2xl">{{ $field->label }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ __('ui.eligibility_reassure') }}</p>

                    <select id="answer-{{ $field->key }}" name="answers[{{ $field->key }}]"
                            aria-label="{{ $field->label }}"
                            x-bind:required="step === {{ $index }}"
                            class="field-input mt-6 @error('answers.'.$field->key) field-input-invalid @enderror">
                        <option value="">{{ __('ui.not_sure') }}</option>
                        @foreach ($field->options ?? [] as $option)
                            <option value="{{ $option }}" @selected(old('answers.'.$field->key) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                    @error('answers.'.$field->key)
                        <p class="field-error"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            {{-- Contact step: where to send the result --}}
            <div x-show="step === {{ $total }}" x-cloak class="px-6 py-8 sm:px-8">
                <h2 class="font-display text-xl font-bold text-navy sm:text-2xl">{{ __('ui.eligibility_contact_title') }}</h2>
                <p class="mt-1 text-sm text-muted">{{ __('ui.eligibility_contact_lead') }}</p>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <x-ui.form-field name="name" label="Full name"
                                     x-bind:required="step === {{ $total }}" autocomplete="name" />
                    <x-ui.form-field name="phone" label="Phone (WhatsApp)" type="tel"
                                     x-bind:required="step === {{ $total }}" autocomplete="tel" />
                </div>
                <div class="mt-5">
                    <x-ui.form-field name="email" label="Email (optional)" type="email" autocomplete="email" />
                </div>

                <div class="mt-6">
                    <x-ui.checkbox-field name="consent" :label="__('ui.eligibility_consent')"
                                         x-bind:required="step === {{ $total }}" />
                </div>
            </div>

            <input type="hidden" name="utm_source" value="{{ request('utm_source') }}">
            <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}">
            <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}">

            {{-- Wizard controls --}}
            <div class="flex items-center gap-3 border-t border-line bg-marble px-6 py-5 sm:px-8">
                <button type="button" @click="back()" x-show="step > 0" x-cloak class="btn-outline">
                    <x-icon name="arrow-left" class="h-4 w-4 rtl-flip" />
                    {{ __('ui.eligibility_back') }}
                </button>
                <span class="flex-1"></span>
                <button type="button" @click="next()" x-show="step < contact" x-cloak class="btn-primary">
                    {{ __('ui.eligibility_next') }}
                    <x-icon name="arrow-right" class="h-4 w-4 rtl-flip" />
                </button>
                <button type="submit" x-show="step === contact" x-cloak class="btn-gold">
                    <x-icon name="stamp" class="h-4 w-4" />
                    {{ __('ui.eligibility_submit') }}
                </button>
            </div>
        </form>

        <p class="mt-5 text-center text-xs text-muted">{{ __('ui.eligibility_reassure') }}</p>
        <p class="mt-3 text-center text-xs leading-relaxed text-muted">{{ __('ui.footer_disclaimer') }}</p>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.ggTrack) { window.ggTrack('eligibility_started', { program: '{{ $program->slug }}' }); }
        });
    </script>
@endpush
