@extends('layouts.app')

@section('title', 'About Us')

@section('meta_description', 'Global Gates Consultant helps families and professionals make informed visa decisions — eligibility first, then the strongest possible case.')

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
            ])->values(),
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">About</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">Honest advice, before you apply.</h1>
            <p class="mt-4 max-w-2xl text-slate-200">
                Global Gates Consultant helps families and professionals make informed visa decisions.
                We check your eligibility first, then build the strongest possible case.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 class="font-display text-3xl font-extrabold text-navy">Meet the team</h2>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($team as $member)
                <div class="reveal rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="grid h-14 w-14 place-items-center rounded-full bg-ice font-display text-lg font-extrabold text-royal">
                        {{ strtoupper(substr($member->name, 0, 1)) }}
                    </span>
                    <h3 class="mt-4 font-display text-lg font-bold text-navy">{{ $member->name }}</h3>
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky">{{ $member->role }}</p>
                    @if ($member->bio)
                        <p class="mt-3 text-sm text-muted">{{ $member->bio }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-ice">
        <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="font-display text-3xl font-extrabold text-navy">Frequently asked questions</h2>
            <div class="mt-8 space-y-4">
                @foreach ($faqs as $faq)
                    <details class="reveal rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <summary class="cursor-pointer font-display text-base font-bold text-navy">{{ $faq->question }}</summary>
                        <p class="mt-3 text-sm text-muted">{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endsection
