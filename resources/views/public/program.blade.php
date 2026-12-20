@extends('layouts.app')

@section('title', $program->name)

@section('meta_description', \Illuminate\Support\Str::limit($program->summary, 150))

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $program->country->name, 'item' => route('countries.show', $program->country->slug)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $program->name, 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
    @if ($program->faqs->isNotEmpty())
        <script type="application/ld+json">
            {!! json_encode([
                '@@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $program->faqs->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                ])->values(),
            ], JSON_UNESCAPED_SLASHES) !!}
        </script>
    @endif
@endpush

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <a href="{{ route('countries.show', $program->country->slug) }}" class="text-xs font-semibold uppercase tracking-wider text-sky">
                {{ $program->country->name }}
            </a>
            <h1 class="mt-3 font-display text-4xl font-extrabold">{{ $program->name }}</h1>
            <p class="mt-4 max-w-2xl text-slate-200">{{ $program->summary }}</p>
            <a href="{{ route('eligibility.create', $program->slug) }}"
               class="mt-8 inline-block rounded-full bg-white px-6 py-3 text-sm font-semibold text-navy shadow transition hover:bg-slate-100">
                Check My Eligibility, Free
            </a>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <h2 class="font-display text-xl font-bold text-navy">Eligibility check</h2>
            <p class="mt-2 text-sm text-muted">
                Six quick questions. You will get an instant result: Strong, Possible, or Not Yet — with the next steps.
                No charge and no obligation.
            </p>
            <a href="{{ route('eligibility.create', $program->slug) }}"
               class="mt-6 inline-block rounded-full bg-royal px-6 py-3 text-sm font-semibold text-white shadow transition hover:bg-navy">
                Start the 3-minute check
            </a>
        </div>
    </section>

    @if (! empty($program->checklist))
        <section class="bg-ice">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <h2 class="font-display text-2xl font-extrabold text-navy">Document checklist</h2>
                <p class="mt-2 max-w-2xl text-sm text-muted">
                    Generate this list after your eligibility result. Preparing these early greatly reduces delays.
                </p>
                <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach ($program->checklist as $item)
                        <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 text-sm text-ink shadow-sm">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-royal text-[10px] font-bold text-white">✓</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection
