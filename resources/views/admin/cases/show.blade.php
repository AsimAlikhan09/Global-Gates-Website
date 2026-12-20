@extends('layouts.admin')

@section('title', 'Case ' . $caseFile->case_code)

@php
    $route = $stages->filter(fn ($stage) => $stage->program_id === null || $stage->program_id === $caseFile->program_id)->values();
@endphp

@section('banner')
    <x-admin.banner :title="$caseFile->case_code" :lead="trim(($caseFile->lead?->name ?? 'Client removed').', '.($caseFile->program?->name ?? 'no programme'), ', ')" :scene="$caseFile->program?->country?->flag ?? 'us'" :back="route('admin.cases.index')" back-label="Cases">
        <div class="flex flex-wrap items-center gap-3">
            <span class="rounded-full border border-white/50 px-4 py-2 text-sm font-semibold text-white">{{ ucfirst(str_replace('_', ' ', $caseFile->status->value)) }}</span>
            @if ($caseFile->lead)<a href="{{ route('admin.leads.show', $caseFile->lead) }}" class="btn-gold">Open client</a>@endif
        </div>
        @if ($route->count() > 1)
            <x-slot:below>
                <x-site.route-stages class="mt-10 hidden lg:flex" :names="$route->pluck('name')" :at="(int) $route->search(fn ($stage) => $stage->id === $caseFile->stage_id)" />
            </x-slot:below>
        @endif
    </x-admin.banner>
@endsection

@section('content')
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <div class="panel p-5">
                <dl class="grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
                    <div><dt class="text-xs text-slate-500">Program</dt><dd class="font-medium text-slate-700">{{ $caseFile->program?->name ?? '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Stage</dt><dd class="font-medium text-slate-700">{{ $caseFile->stage?->name ?? 'Not set' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Opened</dt><dd class="font-medium text-slate-700">{{ $caseFile->created_at?->format('d M Y') }}</dd></div>
                </dl>
            </div>

            <div class="panel p-5">
                <h3 class="mb-4 font-display text-base font-bold text-navy">Client-visible timeline</h3>
                <ol class="space-y-4 border-l border-slate-200 pl-5">
                    @forelse ($caseFile->updates as $update)
                        <li class="relative">
                            <span class="absolute -left-[1.6rem] top-1.5 h-2.5 w-2.5 rounded-full bg-royal ring-4 ring-slate-100"></span>
                            <p class="text-sm font-semibold text-navy">{{ $update->stage?->name ?? 'Update' }}</p>
                            <p class="text-sm text-slate-600">{{ $update->message }}</p>
                            <p class="text-xs text-slate-500">{{ $update->created_at?->format('d M Y, H:i') }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-slate-500">No updates yet.</li>
                    @endforelse
                </ol>
            </div>
        </div>

        <div class="panel p-5">
            <h3 class="mb-4 font-display text-base font-bold text-navy">Advance case</h3>
            <form method="POST" action="{{ route('admin.cases.update', $caseFile) }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <div>
                    <label class="ctl-label">Stage</label>
                    <select name="stage_id" class="ctl">
                        <option value="">Not set</option>
                        @foreach ($stages as $stage)
                            <option value="{{ $stage->id }}" @selected($caseFile->stage_id === $stage->id)>{{ $stage->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ctl-label">Status</label>
                    <select name="status" class="ctl">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($caseFile->status === $status)>{{ ucfirst(str_replace('_', ' ', $status->value)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ctl-label">Message to client (optional)</label>
                    <textarea name="message" rows="3" class="ctl" placeholder="Leave blank to use the stage's default message."></textarea>
                </div>
                <button class="abtn abtn-primary w-full">Save changes</button>
            </form>
        </div>
    </div>
@endsection
