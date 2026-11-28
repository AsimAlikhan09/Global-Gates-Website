@extends('layouts.app')

@section('title', 'Your Eligibility Result')

@section('content')
    @php
        $bandStyles = [
            'strong' => ['label' => 'Strong', 'ring' => 'border-emerald-200 bg-emerald-50', 'text' => 'text-emerald-700'],
            'possible' => ['label' => 'Possible', 'ring' => 'border-amber-200 bg-amber-50', 'text' => 'text-amber-700'],
            'not_yet' => ['label' => 'Not Yet', 'ring' => 'border-rose-200 bg-rose-50', 'text' => 'text-rose-700'],
        ][$lead->band->value];
        $whatsapp = 'https://wa.me/'.$site['whatsapp'].'?text='.urlencode(
            "Hi Global Gates, my eligibility result for {$program->name} is: {$bandStyles['label']} (score {$lead->score})."
        );
    @endphp

    <section class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <p class="text-xs font-semibold uppercase tracking-wider text-royal">{{ $program->name }}</p>
        <h1 class="mt-2 font-display text-3xl font-extrabold text-navy">Your honest result</h1>

        <div class="mt-8 rounded-2xl border {{ $bandStyles['ring'] }} p-8">
            <span class="font-display text-4xl font-extrabold {{ $bandStyles['text'] }}">{{ $bandStyles['label'] }}</span>
            <p class="mt-3 text-sm text-muted">Eligibility score: {{ $lead->score }} / 100</p>
            <p class="mt-4 text-sm text-muted">
                @if ($lead->band->value === 'strong')
                    You meet the key requirements for this program. The next step is to confirm your documents.
                @elseif ($lead->band->value === 'possible')
                    You are close. Improving your English test score or work experience can move you to Strong.
                @else
                    You are not yet eligible. We will show you exactly what to fix before applying.
                @endif
            </p>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener"
               class="rounded-full bg-green-500 px-6 py-3 text-sm font-semibold text-white shadow transition hover:bg-green-600">
                Send my result on WhatsApp
            </a>
            <a href="{{ route('programs.show', $program->slug) }}"
               class="rounded-full border border-slate-300 px-6 py-3 text-sm font-semibold text-navy transition hover:bg-slate-50">
                Back to program
            </a>
        </div>

        <p class="mt-10 text-xs leading-relaxed text-muted">
            Disclaimer: Global Gates is a consultancy. Visa decisions are made solely by the immigration authorities.
            This result is a guidance estimate, not a guarantee.
        </p>
    </section>
@endsection
