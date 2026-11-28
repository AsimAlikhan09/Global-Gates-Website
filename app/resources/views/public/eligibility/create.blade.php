@extends('layouts.app')

@section('title', 'Eligibility Check')

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">{{ $program->country->name }} • {{ $program->code }}</p>
            <h1 class="mt-3 font-display text-3xl font-extrabold">{{ $program->name }}</h1>
            <p class="mt-3 text-slate-200">Answer the questions below. It takes about 3 minutes.</p>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('eligibility.store', $program->slug) }}"
              class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf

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
            </div>

            <div class="mt-8 space-y-5">
                @foreach ($form->fields as $field)
                    <div>
                        <label class="block text-sm font-semibold text-navy" for="answer-{{ $field->key }}">{{ $field->label }}</label>
                        <select id="answer-{{ $field->key }}" name="answers[{{ $field->key }}]" required
                                class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-royal focus:outline-none">
                            <option value="">Select…</option>
                            @foreach ($field->options ?? [] as $option)
                                <option value="{{ $option }}" @selected(old('answers.'.$field->key) === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>

            @foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $utm)
                <input type="hidden" name="{{ $utm }}" value="{{ request($utm) }}">
            @endforeach

            <label class="mt-8 flex items-start gap-3 text-sm text-muted">
                <input type="checkbox" name="consent" value="1" required class="mt-1 rounded border-slate-300">
                <span>I agree to be contacted about my enquiry and accept the privacy policy.</span>
            </label>

            <button type="submit"
                    class="mt-8 w-full rounded-full bg-royal px-6 py-3 text-sm font-semibold text-white shadow transition hover:bg-navy">
                See my result
            </button>
        </form>
    </section>
@endsection
