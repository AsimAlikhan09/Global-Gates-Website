@extends('layouts.app')

@section('title', 'Case Tracker')

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Case Tracker</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">See exactly where your file is</h1>
            <p class="mt-4 max-w-2xl text-slate-200">
                Enter your case ID and the phone number on the file. We send a one-time code to confirm it is you.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-xl px-4 py-16 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if (session('tracker.case_id'))
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                <p class="text-sm text-muted">You are already signed in to the case tracker.</p>
                <a href="{{ route('tracker.show') }}"
                   class="mt-6 inline-block rounded-full bg-royal px-6 py-3 text-sm font-semibold text-white shadow transition hover:bg-navy">
                    View my case
                </a>
            </div>
        @elseif (session('otp_sent'))
            <form method="POST" action="{{ route('tracker.verify') }}"
                  class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                @csrf
                <h2 class="font-display text-xl font-extrabold text-navy">Enter your code</h2>
                <p class="mt-2 text-sm text-muted">We sent a 6-digit code for case {{ session('tracker.pending.case_code') }}. It expires in 5 minutes.</p>

                <input type="hidden" name="case_code" value="{{ session('tracker.pending.case_code') }}">

                <div class="mt-6">
                    <label class="block text-sm font-semibold text-navy" for="code">6-digit code</label>
                    <input id="code" name="code" inputmode="numeric" maxlength="6" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-center text-lg tracking-[.5em] focus:border-royal focus:outline-none">
                    @error('code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="mt-8 w-full rounded-full bg-royal px-6 py-3 text-sm font-semibold text-white shadow transition hover:bg-navy">
                    View my case
                </button>
            </form>

            <form method="POST" action="{{ route('tracker.otp') }}" class="mt-4 text-center">
                @csrf
                <input type="hidden" name="case_code" value="{{ session('tracker.pending.case_code') }}">
                <input type="hidden" name="phone" value="{{ session('tracker.pending.phone') }}">
                <button class="text-sm font-semibold text-royal hover:underline">Resend code</button>
            </form>
        @else
            <form method="POST" action="{{ route('tracker.otp') }}"
                  class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-navy" for="case_code">Case ID</label>
                    <input id="case_code" name="case_code" value="{{ old('case_code') }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                    @error('case_code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="mt-5">
                    <label class="block text-sm font-semibold text-navy" for="phone">Phone on the file</label>
                    <input id="phone" name="phone" value="{{ old('phone') }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                    @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="mt-8 w-full rounded-full bg-royal px-6 py-3 text-sm font-semibold text-white shadow transition hover:bg-navy">
                    Send my code
                </button>
            </form>
        @endif

        <p class="mt-8 text-xs leading-relaxed text-muted">
            Disclaimer: Global Gates is a consultancy. Visa decisions are made solely by the immigration authorities.
        </p>
    </section>
@endsection
