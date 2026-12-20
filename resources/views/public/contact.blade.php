@extends('layouts.app')

@section('title', __('ui.nav_contact'))

@section('meta_description', __('ui.contact_lead'))

@section('content')
    <x-site.page-hero :title="__('ui.contact_title')" :lead="__('ui.contact_lead')" scene="pk" />

    <section class="gg-container grid gap-12 py-12 sm:py-16 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-16">
        <form method="POST" action="{{ route('contact.store') }}" class="relative rounded-2xl bg-white p-5 shadow-e3 sm:p-8" data-utm>
            @csrf
            <x-ui.trap />
            <h2 class="text-2xl font-extrabold text-navy">{{ __('site.contact_form') }}</h2>
            @if (session('status'))<x-ui.alert variant="success" class="mt-5">{{ session('status') }}</x-ui.alert>@endif
            @if ($errors->any())<x-ui.alert variant="error" class="mt-5">{{ __('site.form_error') }}</x-ui.alert>@endif
            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <x-ui.form-field name="name" :label="__('site.full_name')" required autocomplete="name" maxlength="120" />
                <x-ui.form-field name="phone" type="tel" dir="ltr" :label="__('site.phone_whatsapp')" required autocomplete="tel" maxlength="32" placeholder="+92 300 0000000" />
            </div>
            <div class="mt-5"><x-ui.form-field name="email" type="email" dir="ltr" :label="__('site.email_optional')" autocomplete="email" placeholder="you@example.com" /></div>
            <div class="mt-5"><x-site.interest :services="$services" /></div>
            <div class="mt-5">
                <label class="field-label" for="message">{{ __('site.message') }}<span class="text-rose-600"> *</span></label>
                <textarea id="message" name="message" rows="5" required class="field-input @error('message') field-input-invalid @enderror">{{ old('message') }}</textarea>
                @error('message')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="mt-5"><x-ui.checkbox-field name="consent" required :label="__('ui.eligibility_consent')" /></div>
            <button type="submit" class="btn-primary mt-6 w-full sm:w-auto">{{ __('ui.contact_send') }}</button>
        </form>

        <div class="self-start">
            <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" data-gg-whatsapp="contact" class="btn-whatsapp w-full">
                <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
            </a>
            <dl class="mt-6 divide-y divide-line border-y border-line">
                <div class="py-5"><dt class="text-sm text-muted">{{ __('site.phone') }}</dt><dd class="mt-1"><a href="tel:{{ preg_replace('/[^+\d]/', '', $site['phone']) }}" class="font-display text-lg font-bold text-navy hover:text-royal" dir="ltr">{{ $site['phone'] }}</a></dd></div>
                <div class="py-5"><dt class="text-sm text-muted">{{ __('site.email') }}</dt><dd class="mt-1 break-words"><a href="mailto:{{ $site['email'] }}" class="font-display text-lg font-bold text-navy hover:text-royal" dir="ltr">{{ $site['email'] }}</a></dd></div>
                <div class="py-5"><dt class="text-sm text-muted">{{ __('ui.contact_office') }}</dt><dd class="mt-1 font-display text-lg font-bold text-navy">{{ $site['address'] }}</dd></div>
                <div class="py-5"><dt class="text-sm text-muted">{{ __('ui.contact_license') }}</dt><dd class="mt-1 break-words font-display text-lg font-bold text-navy">{{ $site['license_number'] }}</dd></div>
            </dl>
        </div>
    </section>
@endsection
