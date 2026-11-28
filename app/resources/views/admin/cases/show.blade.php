@extends('layouts.admin')

@section('title', 'Case ' . $caseFile->case_code)

@section('content')
    <a href="{{ route('admin.cases.index') }}" class="mb-4 inline-block text-sm text-royal hover:underline">&larr; Back to cases</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="font-display text-xl font-bold text-navy">{{ $caseFile->case_code }}</h2>
                        <p class="text-sm text-slate-500">{{ $caseFile->lead?->name }} &middot; {{ $caseFile->lead?->phone }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold capitalize text-slate-600">{{ str_replace('_', ' ', $caseFile->status->value) }}</span>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
                    <div><dt class="text-xs uppercase text-slate-400">Program</dt><dd class="font-medium text-slate-700">{{ $caseFile->program?->name ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Stage</dt><dd class="font-medium text-slate-700">{{ $caseFile->stage?->name ?? 'Not set' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Opened</dt><dd class="font-medium text-slate-700">{{ $caseFile->created_at?->format('d M Y') }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="mb-3 font-display text-sm font-bold text-navy">Client-visible timeline</h3>
                <ol class="space-y-4 border-l border-slate-200 pl-5">
                    @forelse ($caseFile->updates as $update)
                        <li class="relative">
                            <span class="absolute -left-[1.6rem] top-1.5 h-2.5 w-2.5 rounded-full bg-royal ring-4 ring-slate-100"></span>
                            <p class="text-sm font-semibold text-navy">{{ $update->stage?->name ?? 'Update' }}</p>
                            <p class="text-sm text-slate-600">{{ $update->message }}</p>
                            <p class="text-xs text-slate-400">{{ $update->created_at?->format('d M Y, H:i') }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-slate-400">No updates yet.</li>
                    @endforelse
                </ol>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="mb-3 font-display text-sm font-bold text-navy">Advance case</h3>
            <form method="POST" action="{{ route('admin.cases.update', $caseFile) }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600">Stage</label>
                    <select name="stage_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Not set</option>
                        @foreach ($stages as $stage)
                            <option value="{{ $stage->id }}" @selected($caseFile->stage_id === $stage->id)>{{ $stage->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($caseFile->status === $status)>{{ ucfirst(str_replace('_', ' ', $status->value)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600">Message to client (optional)</label>
                    <textarea name="message" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Leave blank to use the stage's default message."></textarea>
                </div>
                <button class="w-full rounded-lg bg-navy py-2 text-sm font-semibold text-white">Save changes</button>
            </form>
        </div>
    </div>
@endsection
