@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $conversion = $total_leads > 0 ? round($converted_leads / $total_leads * 100, 1) : 0;
        $cards = [
            ['Leads today', $leads_today],
            ['Leads this week', $leads_week],
            ['Strong leads', $strong_leads],
            ['Total leads', $total_leads],
            ['Conversion rate', $conversion . '%'],
        ];
    @endphp

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        @foreach ($cards as [$label, $value])
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-1 font-display text-2xl font-extrabold text-navy">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-3 font-display text-sm font-bold text-navy">Leads by status</h2>
            <ul class="space-y-2 text-sm">
                @forelse ($by_status as $row)
                    <li class="flex items-center justify-between">
                        <span class="capitalize text-slate-600">{{ str_replace('_', ' ', $row->status->value) }}</span>
                        <span class="font-semibold text-navy">{{ $row->total }}</span>
                    </li>
                @empty
                    <li class="text-slate-400">No leads yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-3 font-display text-sm font-bold text-navy">Top programs</h2>
            <ul class="space-y-2 text-sm">
                @forelse ($top_programs as $row)
                    <li class="flex items-center justify-between gap-3">
                        <span class="truncate text-slate-600">{{ $row->name }}</span>
                        <span class="font-semibold text-navy">{{ $row->total }}</span>
                    </li>
                @empty
                    <li class="text-slate-400">No data yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-3 font-display text-sm font-bold text-navy">Top countries</h2>
            <ul class="space-y-2 text-sm">
                @forelse ($top_countries as $row)
                    <li class="flex items-center justify-between gap-3">
                        <span class="truncate text-slate-600">{{ $row->name }}</span>
                        <span class="font-semibold text-navy">{{ $row->total }}</span>
                    </li>
                @empty
                    <li class="text-slate-400">No data yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
