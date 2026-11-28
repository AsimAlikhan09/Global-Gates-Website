@extends('layouts.app')

@section('title', 'Case ' . $caseFile->case_code)

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-royal">Case Tracker</p>
                <h1 class="mt-2 font-display text-3xl font-extrabold text-navy">{{ $caseFile->case_code }}</h1>
                <p class="mt-1 text-sm text-muted">{{ $caseFile->program?->name ?? 'General enquiry' }}</p>
            </div>
            <form method="POST" action="{{ route('tracker.logout') }}">
                @csrf
                <button class="rounded-full border border-slate-300 px-5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Sign out
                </button>
            </form>
        </div>

        <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-slate-400">Current stage</p>
            <p class="mt-1 font-display text-2xl font-extrabold text-navy">{{ $caseFile->stage?->name ?? 'Not set' }}</p>
            @if ($caseFile->stage?->client_message)
                <p class="mt-3 text-sm text-muted">{{ $caseFile->stage->client_message }}</p>
            @endif
        </div>

        <div class="mt-10">
            <h2 class="font-display text-lg font-bold text-navy">Progress timeline</h2>
            <ol class="mt-5 space-y-6 border-l border-slate-200 pl-6">
                @forelse ($caseFile->updates as $update)
                    <li class="relative">
                        <span class="absolute -left-[1.85rem] top-1.5 h-3 w-3 rounded-full bg-royal ring-4 ring-ice"></span>
                        <p class="text-sm font-semibold text-navy">{{ $update->stage?->name ?? 'Update' }}</p>
                        <p class="mt-1 text-sm text-muted">{{ $update->message }}</p>
                        <p class="mt-1 text-xs text-slate-400">{{ $update->created_at?->format('d M Y, H:i') }}</p>
                    </li>
                @empty
                    <li class="text-sm text-slate-400">No updates yet. Your consultant will post progress here.</li>
                @endforelse
            </ol>
        </div>

        <p class="mt-10 text-xs leading-relaxed text-muted">
            Disclaimer: Global Gates is a consultancy. Visa decisions are made solely by the immigration authorities.
        </p>
    </section>
@endsection
