@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    {{-- ========================== HEADER BAND ========================== --}}
    <section class="gg-cover text-white">
        <div class="gg-container py-10 sm:py-14">
            <x-ui.section-header level="1" light
                :eyebrow="__('ui.nav_contact')"
                :title="__('ui.contact_title')"
                :lead="__('ui.contact_lead')" />
        </div>
    </section>

    <section class="gg-container py-12 sm:py-16">
        <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">

            {{-- ======================= CONTACT DETAILS ======================= --}}
            <div class="reveal space-y-4 self-start">
                <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
                   data-gg-whatsapp="contact" class="btn-whatsapp w-full">
                    <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
                </a>

                <a href="tel:{{ $site['phone'] }}" class="card-lift flex items-center gap-4 p-5">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-ice text-royal">
                        <x-icon name="phone" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-eyebrow uppercase text-muted">Phone</span>
                        <span class="num mt-0.5 block truncate font-semibold text-navy">{{ $site['phone'] }}</span>
                    </span>
                </a>

                <a href="mailto:{{ $site['email'] }}" class="card-lift flex items-center gap-4 p-5">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-ice text-royal">
                        <x-icon name="mail" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-eyebrow uppercase text-muted">Email</span>
                        <span class="mt-0.5 block truncate font-semibold text-navy">{{ $site['email'] }}</span>
                    </span>
                </a>

                <div class="card flex items-center gap-4 p-5">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-ice text-royal">
                        <x-icon name="pin" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-eyebrow uppercase text-muted">{{ __('ui.contact_office') }}</span>
                        <span class="mt-0.5 block font-semibold text-navy">{{ $site['address'] }}</span>
                    </span>
                </div>

                <div class="card flex items-center gap-4 p-5">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-navy text-gold">
                        <x-icon name="shield" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-eyebrow uppercase text-muted">{{ __('ui.contact_license') }}</span>
                        <span class="mt-0.5 block truncate font-semibold text-navy">{{ $site['license_number'] }}</span>
                    </span>
                </div>
            </div>

            {{-- =========================== FORM =========================== --}}
            <div class="reveal card p-6 sm:p-8" style="transition-delay:80ms">
                <h2 class="text-h3">Send us a message</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('ui.contact_lead') }}</p>

                @if (session('status'))
                    <x-ui.alert variant="success" class="mt-4">{{ session('status') }}</x-ui.alert>
                @endif

                @if ($errors->any())
                    <x-ui.alert variant="error" class="mt-4">Please complete the required fields and try again.</x-ui.alert>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="mt-6">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.form-field name="name" label="Full name" required placeholder="Your full name" />
                        <x-ui.form-field name="phone" type="tel" label="Phone (WhatsApp)" required placeholder="+92 300 0000000" />
                    </div>

                    <div class="mt-5">
                        <x-ui.form-field name="email" type="email" label="Email (optional)" placeholder="you@example.com" />
                    </div>

                    <div class="mt-5">
                        <label class="field-label" for="message">Message <span class="text-rose-500">*</span></label>
                        <textarea id="message" name="message" rows="5" required
                                  class="field-input @error('message') field-input-invalid @enderror">{{ old('message') }}</textarea>
                        @error('message')<p class="field-error"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-6">
                        <x-ui.checkbox-field name="consent" required value="1"
                            label="I agree to be contacted about my enquiry and accept the privacy policy." />
                    </div>

                    <x-ui.button type="submit" variant="primary" icon="send" class="mt-6 w-full">
                        {{ __('ui.contact_send') }}
                    </x-ui.button>

                    <p class="mt-3 text-center text-xs leading-relaxed text-muted">{{ __('ui.eligibility_reassure') }}</p>
                </form>
            </div>

        </div>
    </section>
@endsection
