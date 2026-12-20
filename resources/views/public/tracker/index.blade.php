@extends('layouts.app')

@section('title', __('ui.nav_tracker'))

@section('content')
    <section class="wizard">
        <div class="hero-photos" aria-hidden="true"><x-site.photo scene="us" class="is-on" /></div>
        <div class="gg-container flex flex-1 flex-col py-10 sm:py-14">
            <div class="my-auto grid items-center gap-10 lg:grid-cols-[minmax(0,1fr)_27rem] lg:gap-16">
                <div>
                    <h1 class="anim-fade-up max-w-xl text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl">{{ __('site.track_title') }}</h1>
                    <p class="anim-fade-up mt-5 max-w-lg text-lg leading-relaxed text-slate-200" style="animation-delay:80ms">{{ __('site.tracker_lead') }}</p>
                </div>
                <div class="step-in rounded-2xl bg-white p-6 text-ink shadow-e3 sm:p-8">
                    @if (session('status'))<x-ui.alert variant="info" class="mb-6">{{ session('status') }}</x-ui.alert>@endif
                    @if (session('tracker.case_id'))
                        <p class="text-body-lg text-navy">{{ __('ui.tracker_signed_in') }}</p>
                        <a href="{{ route('tracker.show') }}" class="btn-gold mt-6 w-full">{{ __('ui.tracker_view_case') }}</a>
                    @elseif (session('otp_sent'))
                        <form method="POST" action="{{ route('tracker.verify') }}">
                            @csrf
                            <h2 class="text-2xl font-extrabold text-navy">{{ __('site.tracker_enter_code') }}</h2>
                            <p class="mt-2 text-muted">{{ __('site.tracker_code_sent', ['code' => session('tracker.pending.case_code')]) }}</p>
                            <input type="hidden" name="case_code" value="{{ session('tracker.pending.case_code') }}">
                            <label class="field-label mt-6" for="code">{{ __('ui.tracker_code') }}</label>
                            <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus dir="ltr"
                                   class="field-input num text-center font-display text-2xl font-extrabold tracking-[.4em] @error('code') field-input-invalid @enderror">
                            @error('code')<p class="field-error">{{ $message }}</p>@enderror
                            <button type="submit" class="btn-gold mt-6 w-full">{{ __('ui.tracker_verify') }}</button>
                        </form>
                        <form method="POST" action="{{ route('tracker.otp') }}" class="mt-2 text-center">
                            @csrf
                            <input type="hidden" name="case_code" value="{{ session('tracker.pending.case_code') }}">
                            <input type="hidden" name="phone" value="{{ session('tracker.pending.phone') }}">
                            <button class="link text-sm">{{ __('ui.tracker_resend') }}</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('tracker.otp') }}" class="grid gap-5">
                            @csrf
                            <h2 class="text-2xl font-extrabold text-navy">{{ __('site.tracker_card') }}</h2>
                            <x-ui.form-field name="case_code" :label="__('ui.tracker_case_id')" required dir="ltr" autocomplete="off" placeholder="GG-2026-0147" :hint="__('site.tracker_help')" />
                            <x-ui.form-field name="phone" type="tel" :label="__('ui.tracker_phone')" required dir="ltr" autocomplete="tel" placeholder="+92 300 0000000" />
                            <button type="submit" class="btn-gold w-full">{{ __('ui.tracker_send_code') }}</button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="mt-14 hidden pb-10 lg:block">
                <p class="mb-3 flex items-center gap-3 text-slate-200">{{ __('site.tracker_preview') }} <span class="rounded-full border border-white/40 px-2.5 py-0.5 text-sm">{{ __('site.track_example') }}</span></p>
                <x-site.route-stages :names="__('site.track_stages')" :at="2" />
            </div>
        </div>
    </section>
@endsection
