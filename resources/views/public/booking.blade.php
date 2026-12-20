@extends('layouts.app')

@section('title', 'Book a Consultation')

@section('content')
    {{-- ========================== HEADER BAND ========================== --}}
    <section class="gg-cover text-white">
        <div class="gg-container py-10 sm:py-14">
            <x-ui.section-header level="1" light
                :eyebrow="__('ui.nav_book')"
                title="Reserve a slot with a consultant"
                :lead="__('ui.booking_lead')" />
        </div>
    </section>

    <section class="gg-container py-12 sm:py-16">
        <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">

            {{-- ==================== BOARDING-PASS SUMMARY ==================== --}}
            <x-ui.ticket-card dark flush class="reveal self-start">
                <div class="p-7 sm:p-8">
                    <p class="eyebrow-light">How it works</p>
                    <h2 class="mt-3 text-2xl font-extrabold text-white">Your booking pass</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        Pick a slot, we confirm it, then you meet your consultant. Booking is free.
                    </p>

                    <ol class="mt-7 space-y-6">
                        <li class="flex gap-4">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/10 font-display text-sm font-bold text-gold-soft ring-1 ring-gold/40">1</span>
                            <div>
                                <p class="font-semibold text-white">Pick a day and time</p>
                                <p class="mt-0.5 text-sm leading-relaxed text-slate-300">One booking per slot, so you are never double-booked.</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/10 font-display text-sm font-bold text-gold-soft ring-1 ring-gold/40">2</span>
                            <div>
                                <p class="font-semibold text-white">We confirm your slot</p>
                                <p class="mt-0.5 text-sm leading-relaxed text-slate-300">A short confirmation arrives by email and WhatsApp.</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/10 font-display text-sm font-bold text-gold-soft ring-1 ring-gold/40">3</span>
                            <div>
                                <p class="font-semibold text-white">Meet your consultant</p>
                                <p class="mt-0.5 text-sm leading-relaxed text-slate-300">A focused session on your profile and honest next steps.</p>
                            </div>
                        </li>
                    </ol>
                </div>

                <div class="perforation"></div>

                <div class="p-7 sm:p-8">
                    <ul class="space-y-3 text-sm leading-relaxed text-slate-300">
                        <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />{{ __('ui.hero_trust_2') }}</li>
                        <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />{{ __('ui.trust_why_no_3') }}</li>
                    </ul>

                    <div class="mt-6 border-t border-white/10 pt-5">
                        <p class="text-eyebrow uppercase text-gold-soft">{{ __('ui.trust_license') }}</p>
                        <p class="mt-1 font-semibold text-white">{{ $site['license_number'] }}</p>
                    </div>
                </div>
            </x-ui.ticket-card>

            {{-- ============================ FORM ============================ --}}
            <div class="reveal card p-6 sm:p-8" style="transition-delay:80ms">
                <h2 class="text-h3">Your details</h2>

                @if (session('status'))
                    <x-ui.alert variant="success" class="mt-4">{{ session('status') }}</x-ui.alert>
                @endif

                @if ($errors->any())
                    <x-ui.alert variant="error" class="mt-4">Please check the highlighted fields and try again.</x-ui.alert>
                @endif

                <form method="POST" action="{{ route('booking.store') }}" onsubmit="ggTrack('booking_confirmed')" class="mt-6">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.form-field name="name" label="Full name" required placeholder="Your full name" />
                        <x-ui.form-field name="phone" type="tel" label="Phone (WhatsApp)" required placeholder="+92 300 0000000" />
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <x-ui.form-field name="email" type="email" label="Email (optional)" placeholder="you@example.com" />

                        <div>
                            <label class="field-label" for="program_id">Interested programme <span class="font-normal text-muted">(optional)</span></label>
                            <select id="program_id" name="program_id" class="field-input pe-10">
                                <option value="">{{ __('ui.not_sure') }}</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>{{ $program->name }}</option>
                                @endforeach
                            </select>
                            @error('program_id')<p class="field-error"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-3">
                        <x-ui.form-field name="date" type="date" label="Date" required />

                        <div>
                            <label class="field-label" for="time">Time <span class="text-rose-500">*</span></label>
                            <select id="time" name="time" required class="field-input pe-10">
                                <option value="">Select a slot</option>
                                @foreach ($slots as $slot)
                                    <option value="{{ $slot }}" @selected(old('time') === $slot)>{{ $slot }}</option>
                                @endforeach
                            </select>
                            @error('time')<p class="field-error"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="field-label" for="mode">Mode <span class="text-rose-500">*</span></label>
                            <select id="mode" name="mode" required class="field-input pe-10">
                                @foreach ($modes as $mode)
                                    <option value="{{ $mode->value }}" @selected(old('mode') === $mode->value)>{{ ucfirst($mode->value) }}</option>
                                @endforeach
                            </select>
                            @error('mode')<p class="field-error"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror
                        </div>
                    </div>

                    @error('slot_at')<p class="field-error mt-3"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror

                    <div class="mt-5">
                        <label class="field-label" for="message">What would you like to discuss? <span class="font-normal text-muted">(optional)</span></label>
                        <textarea id="message" name="message" rows="4" class="field-input @error('message') field-input-invalid @enderror">{{ old('message') }}</textarea>
                        @error('message')<p class="field-error"><x-icon name="warning" class="h-3.5 w-3.5" />{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-6">
                        <x-ui.checkbox-field name="consent" required value="1"
                            label="I agree to be contacted about this booking and accept the privacy policy." />
                    </div>

                    <x-ui.button type="submit" variant="primary" icon="stamp" class="mt-6 w-full">
                        {{ __('ui.booking_confirm') }}
                    </x-ui.button>

                    <p class="mt-3 text-center text-xs leading-relaxed text-muted">{{ __('ui.eligibility_reassure') }}</p>

                    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
                       data-gg-whatsapp="booking" class="btn-whatsapp mt-3 w-full">
                        <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
                    </a>
                </form>
            </div>

        </div>
    </section>
@endsection
