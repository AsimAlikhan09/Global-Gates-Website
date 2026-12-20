@extends('layouts.app')

@section('title', __('ui.eligibility_title').': '.$program->name)

@section('content')
    @php
        $total = $form->fields->count();
        $place = trans('site.places')[$program->country->flag] ?? $program->country->name;
        $optionLabels = trans('site.options');
        $shortLabels = trans('site.fields_short');
        $questions = trans('site.fields');
        $marks = trans('site.option_marks');
    @endphp

    <section class="wizard" x-data="{
                 step: {{ $errors->any() ? $total : 0 }},
                 contact: {{ $total }},
                 answers: {{ Js::from((object) old('answers', [])) }},
                 labels: {{ Js::from($optionLabels) }},
                 keys: {{ Js::from($form->fields->pluck('key')) }},
                 get answered() { return !! this.answers[this.keys[this.step]] },
                 get progress() { return this.step / (this.contact || 1) },
                 said(i) { const a = this.answers[this.keys[i]]; return a ? (this.labels[a] ?? a) : (this.step > i ? {{ Js::from(__('ui.not_sure')) }} : '') },
                 show(step) { this.step = Math.max(0, Math.min(this.contact, step)); this.$nextTick(() => { const h = this.$root.querySelector('[data-step=\'' + this.step + '\'] h2'); h && h.focus({ preventScroll: true }); this.$refs.form.scrollIntoView({ block: 'nearest' }) }) },
                 next() { this.show(this.step + 1) },
                 back() { this.show(this.step - 1) },
                 // A pointer pick moves on by itself; keyboard users confirm with Next or Enter.
                 picked(event) { const at = this.step; if (event.detail > 0) setTimeout(() => { if (this.step === at) this.next() }, 260) },
             }">
        <noscript><style>[x-cloak]{display:block !important}</style></noscript>
        <div class="hero-photos" aria-hidden="true"><x-site.photo :scene="$program->country->flag" class="is-on" /></div>

        <div class="gg-container flex flex-1 flex-col py-6 sm:py-8">
            <a href="{{ route('programs.show', $program->slug) }}" class="inline-flex min-h-[40px] items-center gap-2 self-start text-sm text-slate-200 hover:text-white">
                <x-icon name="arrow-left" class="h-4 w-4 rtl-flip" /><h1 dir="auto">{{ $program->name }}</h1>
            </a>

            {{-- The flight: one stop per question, the plane moves as answers come in --}}
            <div class="flight mt-5" :style="'--n:{{ $total }};--p:' + progress" style="--p:0; --n:{{ $total }}">
                <p class="flight-end"><span>{{ __('site.from') }}</span>{{ __('site.places.pk') }}</p>
                <div class="flight-track">
                    <span class="flight-done"></span>
                    @foreach ($form->fields as $index => $field)
                        <button type="button" class="flight-stop" style="--i:{{ $index }}" @click="show({{ $index }})" :disabled="step < {{ $index }}" :class="{ 'is-past': step > {{ $index }}, 'is-now': step === {{ $index }} }"
                                aria-label="{{ $shortLabels[$field->key] ?? $field->label }}">
                            <i></i>
                            <span class="flight-label">{{ $shortLabels[$field->key] ?? $field->label }}<b x-text="said({{ $index }})"></b></span>
                        </button>
                    @endforeach
                    <span class="flight-plane"><x-icon name="plane" class="h-6 w-6 rtl-flip" /></span>
                </div>
                <p class="flight-end text-end"><span>{{ __('site.to') }}</span>{{ $place }}</p>
            </div>

            <form method="POST" action="{{ route('eligibility.store', $program->slug) }}" x-ref="form"
                  @keydown.enter="if (step < contact && $event.target.tagName !== 'BUTTON') { $event.preventDefault(); next() }"
                  class="my-auto w-full scroll-mt-24 pt-10 sm:pt-14">
                @csrf
                <p class="text-center text-gold-soft" aria-live="polite"
                   x-text="step < contact ? {{ Js::from(__('ui.eligibility_step_of', ['current' => '#C', 'total' => $total])) }}.replace('#C', step + 1) : {{ Js::from(__('site.last_step')) }}">{{ __('ui.eligibility_step_of', ['current' => 1, 'total' => $total]) }}</p>

                @foreach ($form->fields as $index => $field)
                    <fieldset x-show="step === {{ $index }}" data-step="{{ $index }}" @if ($index > 0 || $errors->any()) x-cloak @endif class="step-in">
                        <legend class="sr-only">{{ $questions[$field->key] ?? $field->label }}</legend>
                        <h2 tabindex="-1" class="mx-auto mt-2 max-w-3xl text-center text-3xl font-extrabold leading-tight tracking-tight !outline-none sm:text-5xl">{{ $questions[$field->key] ?? $field->label }}</h2>
                        @if ($field->options)
                            <div class="option-gates">
                                @foreach ($field->options as $option)
                                    @php [$mark, $caption] = $marks[$option] ?? ['@question', $optionLabels[$option] ?? Str::headline($option)]; @endphp
                                    <label class="option-gate" style="--i:{{ $loop->index }}">
                                        <input type="radio" name="answers[{{ $field->key }}]" value="{{ $option }}" x-model="answers['{{ $field->key }}']" @click="picked($event)" aria-label="{{ $optionLabels[$option] ?? Str::headline($option) }}">
                                        <span class="option-mark" aria-hidden="true">@if (Str::startsWith($mark, '@'))<x-icon :name="Str::after($mark, '@')" class="h-9 w-9 sm:h-12 sm:w-12" />@else<span dir="ltr">{{ $mark }}</span>@endif</span>
                                        <span class="option-caption" aria-hidden="true">{{ $caption }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <input type="text" name="answers[{{ $field->key }}]" x-model="answers['{{ $field->key }}']" aria-label="{{ $field->label }}" class="field-input mx-auto mt-8 max-w-xl text-ink">
                        @endif
                    </fieldset>
                @endforeach

                <div x-show="step === contact" data-step="{{ $total }}" @unless ($errors->any()) x-cloak @endunless class="step-in mx-auto mt-4 max-w-2xl rounded-2xl bg-white px-5 py-7 text-ink shadow-e3 sm:px-8">
                    <h2 tabindex="-1" class="text-2xl font-extrabold tracking-tight text-navy !outline-none sm:text-3xl">{{ __('ui.eligibility_contact_title') }}</h2>
                        <p class="mt-2 text-muted">{{ __('ui.eligibility_contact_lead') }}</p>
                        <div class="mt-6 grid gap-5 sm:grid-cols-2">
                            <x-ui.form-field name="name" :label="__('site.full_name')" x-bind:required="step === contact" autocomplete="name" maxlength="120" />
                            <x-ui.form-field name="phone" :label="__('site.phone_whatsapp')" type="tel" dir="ltr" x-bind:required="step === contact" autocomplete="tel" maxlength="32" />
                        </div>
                        <div class="mt-5"><x-ui.form-field name="email" :label="__('site.email_optional')" type="email" dir="ltr" autocomplete="email" /></div>
                        <div class="mt-5"><x-ui.checkbox-field name="consent" :label="__('ui.eligibility_consent')" x-bind:required="step === contact" /></div>
                    </div>

                    
                @foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $utm)
                    <input type="hidden" name="{{ $utm }}" value="{{ request($utm) }}">
                @endforeach

                <div class="mt-8 flex items-center justify-center gap-3">
                    <button type="button" @click="back()" x-show="step > 0" x-cloak class="btn-ghost-light">
                        <x-icon name="arrow-left" class="h-4 w-4 rtl-flip" />{{ __('ui.eligibility_back') }}
                    </button>
                    <button type="button" @click="next()" x-show="step < contact" :class="answered ? 'btn-gold' : 'btn-ghost-light'">
                        <span x-text="answered ? {{ Js::from(__('ui.eligibility_next')) }} : {{ Js::from(__('ui.not_sure')) }}">{{ __('ui.eligibility_next') }}</span>
                        <x-icon name="arrow-right" class="h-4 w-4 rtl-flip" />
                    </button>
                    <button type="submit" x-show="step === contact" x-cloak class="btn-gold">{{ __('ui.eligibility_submit') }}</button>
                </div>
            </form>
            <p class="mt-6 text-center text-sm text-slate-200">{{ __('ui.eligibility_reassure') }}</p>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.ggTrack) { window.ggTrack('eligibility_started', { program: '{{ $program->slug }}' }); }
        });
    </script>
@endpush
