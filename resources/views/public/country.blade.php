@extends('layouts.app')

@section('title', $country->name)

@section('meta_description', \Illuminate\Support\Str::limit($country->summary, 150))

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $country->name, 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Country</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">{{ $country->name }}</h1>
            <p class="mt-4 max-w-2xl text-slate-200">{{ $country->summary }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 class="font-display text-2xl font-extrabold text-navy">Available programs</h2>
        <div class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach ($country->programs as $program)
                <a href="{{ route('programs.show', $program->slug) }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <span class="inline-flex rounded-md bg-ice px-2 py-1 text-xs font-bold uppercase tracking-wide text-royal">{{ $program->code }}</span>
                    <h3 class="mt-3 font-display text-lg font-bold text-navy group-hover:text-royal">{{ $program->name }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ $program->summary }}</p>
                </a>
            @endforeach
        </div>
    </section>
@endsection
