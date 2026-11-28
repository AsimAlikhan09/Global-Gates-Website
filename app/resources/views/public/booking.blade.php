@extends('layouts.app')

@section('title', 'Book a Consultation')

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Book Consultation</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">Reserve a slot with a consultant</h1>
            <p class="mt-4 max-w-2xl text-slate-200">
                Pick a day, time and mode. We confirm your slot by email and WhatsApp. Slots are limited to one booking each.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('booking.store') }}"
              class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf

            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                    Please check the highlighted fields and try again.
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

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-navy" for="email">Email (optional)</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy" for="program_id">Interested program (optional)</label>
                    <select id="program_id" name="program_id"
                            class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                        <option value="">Not sure yet</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>{{ $program->name }}</option>
                        @endforeach
                    </select>
                    @error('program_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-3">
                <div>
                    <label class="block text-sm font-semibold text-navy" for="date">Date</label>
                    <input id="date" type="date" name="date" value="{{ old('date') }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                    @error('date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy" for="time">Time</label>
                    <select id="time" name="time" required
                            class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                        <option value="">Select a slot</option>
                        @foreach ($slots as $slot)
                            <option value="{{ $slot }}" @selected(old('time') === $slot)>{{ $slot }}</option>
                        @endforeach
                    </select>
                    @error('time') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy" for="mode">Mode</label>
                    <select id="mode" name="mode" required
                            class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                        @foreach ($modes as $mode)
                            <option value="{{ $mode->value }}" @selected(old('mode') === $mode->value)>{{ ucfirst($mode->value) }}</option>
                        @endforeach
                    </select>
                    @error('mode') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
            @error('slot_at') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror

            <div class="mt-5">
                <label class="block text-sm font-semibold text-navy" for="message">What would you like to discuss? (optional)</label>
                <textarea id="message" name="message" rows="4"
                          class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-royal focus:outline-none">{{ old('message') }}</textarea>
                @error('message') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <label class="mt-6 flex items-start gap-3 text-sm text-muted">
                <input type="checkbox" name="consent" value="1" required class="mt-1 rounded border-slate-300">
                <span>I agree to be contacted about this booking and accept the privacy policy.</span>
            </label>
            @error('consent') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

            <button type="submit"
                    class="mt-8 w-full rounded-full bg-royal px-6 py-3 text-sm font-semibold text-white shadow transition hover:bg-navy">
                Confirm booking
            </button>
        </form>
    </section>
@endsection
