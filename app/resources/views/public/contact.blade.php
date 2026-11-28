@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Contact</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">Talk to a consultant</h1>
            <p class="mt-4 max-w-2xl text-slate-200">
                Tell us a little about your plans and we will get back to you shortly.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-1">
                <h2 class="font-display text-2xl font-extrabold text-navy">Get in touch</h2>
                <dl class="mt-6 space-y-4 text-sm text-muted">
                    <div>
                        <dt class="font-semibold text-navy">Phone / WhatsApp</dt>
                        <dd class="mt-1">{{ $site['phone'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-navy">Email</dt>
                        <dd class="mt-1">{{ $site['email'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-navy">Office</dt>
                        <dd class="mt-1">{{ $site['address'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-navy">Licence</dt>
                        <dd class="mt-1">{{ $site['license_number'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('contact.store') }}"
                      class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                    @csrf

                    @if (session('status'))
                        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                            Please complete the required fields and try again.
                        </div>
                    @endif

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-navy" for="name">Full name</label>
                            <input id="name" name="name" value="{{ old('name') }}" required
                                   class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                            @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-navy" for="phone">Phone (WhatsApp)</label>
                            <input id="phone" name="phone" value="{{ old('phone') }}" required
                                   class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                            @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-navy" for="email">Email (optional)</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-navy" for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required
                                  class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <label class="mt-6 flex items-start gap-3 text-sm text-muted">
                        <input type="checkbox" name="consent" value="1" required class="mt-1 rounded border-slate-300">
                        <span>I agree to be contacted about my enquiry and accept the privacy policy.</span>
                    </label>
                    @error('consent') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

                    <button type="submit"
                            class="mt-8 w-full rounded-full bg-royal px-6 py-3 text-sm font-semibold text-white shadow transition hover:bg-navy">
                        Send message
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
