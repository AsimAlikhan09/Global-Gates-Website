@extends('layouts.app')

@section('title', 'Blog')

@section('meta_description', 'Visa guides and updates for Pakistanis — AEWV, Ireland CSEP, Australia 189/190/491 and USA EB-2 NIW. Practical advice on documents and timelines.')

@section('content')
    <section class="bg-gradient-to-br from-navy to-royal text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-sky">Blog</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold">Guides and updates</h1>
            <p class="mt-4 max-w-2xl text-slate-200">
                Practical advice on documents, timelines and the visa process.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}"
                   class="reveal group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky">
                        {{ $post->published_at?->format('M d, Y') }}
                    </p>
                    <h3 class="mt-3 font-display text-lg font-bold text-navy group-hover:text-royal">{{ $post->title }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
