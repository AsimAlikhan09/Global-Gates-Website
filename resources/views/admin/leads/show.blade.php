@extends('layouts.admin')

@section('title', 'Lead #' . $lead->id)

@section('content')
    <a href="{{ route('admin.leads.index') }}" class="mb-4 inline-block text-sm text-royal hover:underline">&larr; Back to leads</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="font-display text-xl font-bold text-navy">{{ $lead->name }}</h2>
                        <p class="text-sm text-slate-500">{{ $lead->phone }} @if($lead->email) &middot; {{ $lead->email }} @endif</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold capitalize text-slate-600">{{ $lead->band->value === 'not_yet' ? 'Not Yet' : $lead->band->value }}</span>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
                    <div><dt class="text-xs uppercase text-slate-400">Program</dt><dd class="font-medium text-slate-700">{{ $lead->program?->name ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Score</dt><dd class="font-medium text-slate-700">{{ $lead->score }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Source</dt><dd class="font-medium text-slate-700">{{ $lead->source ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Assignee</dt><dd class="font-medium text-slate-700">{{ $lead->assignee?->name ?? 'Unassigned' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Created</dt><dd class="font-medium text-slate-700">{{ $lead->created_at?->format('d M Y, H:i') }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">UTM</dt><dd class="font-medium text-slate-700">{{ $lead->utm_source ?? '—' }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="mb-3 font-display text-sm font-bold text-navy">Eligibility answers</h3>
                <dl class="grid gap-2 text-sm sm:grid-cols-2">
                    @forelse (($lead->answers ?? []) as $key => $value)
                        <div class="rounded-lg bg-slate-50 px-3 py-2">
                            <dt class="text-xs uppercase text-slate-400">{{ str_replace('_', ' ', $key) }}</dt>
                            <dd class="text-slate-700">{{ is_array($value) ? implode(', ', $value) : $value }}</dd>
                        </div>
                    @empty
                        <p class="text-slate-400">No answers captured.</p>
                    @endforelse
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="mb-3 font-display text-sm font-bold text-navy">Activity &amp; notes</h3>
                <ul class="space-y-3">
                    @forelse ($lead->notes as $note)
                        <li class="rounded-lg border border-slate-100 bg-slate-50 px-4 py-3">
                            <p class="text-sm text-slate-700">{{ $note->note }}</p>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $note->user?->name ?? 'System' }} &middot; {{ $note->created_at?->diffForHumans() }}
                                @if ($note->follow_up_at) &middot; follow-up {{ $note->follow_up_at->format('d M Y') }} @endif
                            </p>
                        </li>
                    @empty
                        <li class="text-sm text-slate-400">No notes yet.</li>
                    @endforelse
                </ul>

                <form method="POST" action="{{ route('admin.leads.notes.store', $lead) }}" class="mt-4 space-y-3 border-t border-slate-100 pt-4">
                    @csrf
                    <textarea name="note" rows="3" required placeholder="Add a note…"
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal focus:outline-none"></textarea>
                    <div class="flex items-center gap-3">
                        <input type="date" name="follow_up_at" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <button class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">Add note</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="mb-3 font-display text-sm font-bold text-navy">Pipeline</h3>
                <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-600">Status</label>
                        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected($lead->status === $status)>{{ ucfirst($status->value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-600">Assigned to</label>
                        <input type="number" name="assigned_to" value="{{ old('assigned_to', $lead->assigned_to) }}"
                               placeholder="User ID" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-600">Source</label>
                        <input type="text" name="source" value="{{ old('source', $lead->source) }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <button class="w-full rounded-lg bg-navy py-2 text-sm font-semibold text-white">Save changes</button>
                </form>
            </div>
        </div>
    </div>
@endsection
