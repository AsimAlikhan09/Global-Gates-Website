@extends('layouts.app')

@section('meta_description', 'Know before you apply. Check your visa eligibility in 3 minutes, free — New Zealand, Ireland, Australia and the USA. No charges, no obligation.')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
            <span class="inline-flex items-center rounded-full border border-white/25 bg-white/10 px-4 py-1 text-xs font-semibold uppercase tracking-wider text-sky">
                Eligible-first • Honest verdict
            </span>
            <h1 class="mt-6 max-w-3xl font-display text-4xl font-extrabold leading-tight sm:text-5xl">
                Know before you apply. Check your visa eligibility in 3 minutes, free.
            </h1>
            <p class="mt-6 max-w-2xl text-lg text-slate-200">
                Pick your country and program, answer a short form, and get an instant honest result —
                Strong, Possible, or Not Yet — with the exact next steps.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#countries" class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-navy shadow transition hover:bg-slate-100">
                    Check My Eligibility
                </a>
                <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" class="rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    Talk on WhatsApp
                </a>
            </div>
        </div>
    </section>

    <section id="countries" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 class="font-display text-3xl font-extrabold text-navy">Choose your destination</h2>
        <p class="mt-3 max-w-2xl text-muted">Launch programs for New Zealand, Ireland, Australia and the United States.</p>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($countries as $country)
                <a href="{{ route('countries.show', $country->slug) }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <span class="inline-grid h-11 w-11 place-items-center rounded-xl bg-ice font-display text-sm font-bold uppercase text-royal">
                        {{ $country->flag }}
                    </span>
                    <h3 class="mt-4 font-display text-lg font-bold text-navy group-hover:text-royal">{{ $country->name }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ $country->summary }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section id="how" class="bg-ice">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="font-display text-3xl font-extrabold text-navy">How it works</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <span class="font-display text-2xl font-extrabold text-gold">01</span>
                    <h3 class="mt-3 font-display text-lg font-bold text-navy">Pick a program</h3>
                    <p class="mt-2 text-sm text-muted">Browse country programs and choose the one that fits you.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <span class="font-display text-2xl font-extrabold text-gold">02</span>
                    <h3 class="mt-3 font-display text-lg font-bold text-navy">Answer 6 quick questions</h3>
                    <p class="mt-2 text-sm text-muted">It takes about 3 minutes and nothing is charged.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <span class="font-display text-2xl font-extrabold text-gold">03</span>
                    <h3 class="mt-3 font-display text-lg font-bold text-navy">Get your honest result</h3>
                    <p class="mt-2 text-sm text-muted">Strong, Possible, or Not Yet — plus what to fix.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
