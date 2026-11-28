@extends('layouts.app')

@section('title', 'Services')

@section('meta_description', 'Tourism, study visa, immigration and citizenship services. Eligibility-first guidance with honest verdicts and no visa guarantees.')

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Services</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">What we help you with</h1>
            <p class="mt-4 max-w-2xl text-slate-200">
                From short visits to long-term settlement, we guide you through every stage of the journey.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ice font-display text-sm font-bold text-royal">01</span>
                <h3 class="mt-4 font-display text-lg font-bold text-navy">Tourism</h3>
                <p class="mt-2 text-sm text-muted">Visitor and family visas with a clean, complete document set.</p>
            </div>
            <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ice font-display text-sm font-bold text-royal">02</span>
                <h3 class="mt-4 font-display text-lg font-bold text-navy">Study Visa</h3>
                <p class="mt-2 text-sm text-muted">Admissions and student visa filing for recognised institutions.</p>
            </div>
            <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ice font-display text-sm font-bold text-royal">03</span>
                <h3 class="mt-4 font-display text-lg font-bold text-navy">Immigration</h3>
                <p class="mt-2 text-sm text-muted">Skilled and employer-sponsored work visas and residency pathways.</p>
            </div>
            <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ice font-display text-sm font-bold text-royal">04</span>
                <h3 class="mt-4 font-display text-lg font-bold text-navy">Citizenship</h3>
                <p class="mt-2 text-sm text-muted">Naturalisation and citizenship eligibility guidance.</p>
            </div>
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('contact.create') }}"
               class="inline-block rounded-full bg-royal px-6 py-3 text-sm font-semibold text-white transition hover:bg-navy">
                {{ __('ui.nav_contact') }}
            </a>
        </div>
    </section>
@endsection
