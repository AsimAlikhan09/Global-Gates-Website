@extends('layouts.app')

@section('title', __('ui.booking_title'))

@section('meta_description', __('ui.booking_lead'))

@section('content')
    <x-site.page-hero :title="__('ui.booking_title')" :lead="__('ui.booking_lead')" scene="pk" />

    <section class="gg-container grid gap-12 py-12 sm:py-16 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-16">
        <form method="POST" action="{{ route('booking.store') }}" onsubmit="window.ggTrack && ggTrack('booking_confirmed')" class="relative rounded-2xl bg-white shadow-e3" data-utm
              x-data="{
                  mode: {{ Js::from(old('mode', $modes[0]->value)) }}, date: {{ Js::from(old('date', '')) }}, taken: [],
                  now: new Date().toLocaleString('sv-SE', { timeZone: 'Asia/Karachi' }),
                  closed(slot) { return this.taken.includes(slot) || (this.date + ' ' + slot) <= this.now.slice(0, 16) && this.date !== '' },
                  load() {
                      if (! this.date) return;
                      const day = this.date + this.mode;
                      fetch({{ Js::from(route('booking.slots')) }} + '?' + new URLSearchParams({ date: this.date, mode: this.mode }), { headers: { Accept: 'application/json' } })
                          .then(r => r.ok ? r.json() : { taken: [] }).then(j => { if (day === this.date + this.mode) this.taken = j.taken }).catch(() => {});
                  },
              }" x-init="load(); $watch('date', () => load()); $watch('mode', () => load())">
            @csrf
            <x-ui.trap />
            <div class="p-5 sm:p-8">
                @if (session('status'))<x-ui.alert variant="success" class="mb-6">{{ session('status') }}</x-ui.alert>@endif
                @if ($errors->any())<x-ui.alert variant="error" class="mb-6">{{ __('site.form_error') }}</x-ui.alert>@endif

                <h2 class="text-2xl font-extrabold text-navy">{{ __('site.your_slot') }}</h2>
                <fieldset class="mt-5">
                    <legend class="field-label">{{ __('site.mode') }}</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($modes as $mode)
                            <label class="choice">
                                <input type="radio" name="mode" x-model="mode" value="{{ $mode->value }}" required @checked(old('mode', $modes[0]->value) === $mode->value)>
                                <span class="choice-dot"></span>{{ trans('site.modes')[$mode->value] ?? ucfirst($mode->value) }}
                            </label>
                        @endforeach
                    </div>
                    @error('mode')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>
                <div class="mt-5 sm:max-w-xs">
                    <x-ui.form-field name="date" type="date" :label="__('site.date')" required x-model="date" min="{{ now('Asia/Karachi')->toDateString() }}" />
                </div>
                <fieldset class="mt-5">
                    <legend class="field-label">{{ __('site.time') }}</legend>
                    <div class="grid grid-cols-3 gap-2 sm:grid-cols-4" dir="ltr">
                        @foreach ($slots as $slot)
                            <label class="choice num justify-center !px-2 text-center" :class="closed('{{ $slot }}') && 'is-closed'">
                                <input type="radio" name="time" value="{{ $slot }}" required :disabled="closed('{{ $slot }}')" @checked(old('time') === $slot)>{{ $slot }}
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-2 text-sm text-muted">{{ __('site.slot_note') }}</p>
                    @error('time')<p class="field-error">{{ $message }}</p>@enderror
                    @error('slot_at')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>
            </div>

            <div class="border-t-2 border-dashed border-line p-5 sm:p-8">
                <h2 class="text-2xl font-extrabold text-navy">{{ __('site.your_details') }}</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-ui.form-field name="name" :label="__('site.full_name')" required autocomplete="name" maxlength="120" />
                    <x-ui.form-field name="phone" type="tel" dir="ltr" :label="__('site.phone_whatsapp')" required autocomplete="tel" maxlength="32" placeholder="+92 300 0000000" />
                    <x-ui.form-field name="email" type="email" dir="ltr" :label="__('site.email_optional')" autocomplete="email" placeholder="you@example.com" />
                    <div>
                        <label class="field-label" for="program_id">{{ __('site.programme_optional') }}</label>
                        <select id="program_id" name="program_id" class="select">
                            <option value="">{{ __('ui.not_sure') }}</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->id }}" @selected((string) old('program_id', request('program')) === (string) $program->id)>{{ $program->name }}</option>
                            @endforeach
                        </select>
                        @error('program_id')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-5"><x-site.interest :services="$services" /></div>
                <div class="mt-5">
                    <label class="field-label" for="message">{{ __('site.discuss_optional') }}</label>
                    <textarea id="message" name="message" rows="4" maxlength="1000" class="field-input">{{ old('message') }}</textarea>
                    @error('message')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mt-5"><x-ui.checkbox-field name="consent" required :label="__('site.consent_booking')" /></div>
                <button type="submit" class="btn-primary mt-6 w-full sm:w-auto">{{ __('ui.booking_confirm') }}</button>
            </div>
        </form>

        <aside class="self-start lg:sticky lg:top-28">
            <ol class="flightpath !space-y-8">
                @foreach (__('site.booking_steps') as [$title, $text])
                    <li>
                        <span class="flightpath-stop num">{{ $loop->iteration }}</span>
                        <div><p class="font-display font-bold text-navy">{{ $title }}</p><p class="mt-0.5 text-sm leading-relaxed text-muted">{{ $text }}</p></div>
                    </li>
                @endforeach
            </ol>
            <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" data-gg-whatsapp="booking" class="btn-outline mt-9 w-full">
                <x-icon name="whatsapp" class="h-5 w-5 text-emerald-600" />{{ __('ui.cta_whatsapp') }}
            </a>
        </aside>
    </section>
@endsection
