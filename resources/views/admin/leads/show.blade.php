@extends('layouts.admin')

@section('title', 'Lead #' . $lead->id)

@section('content')
    <a href="{{ route('admin.leads.index') }}" class="mb-4 inline-block text-sm text-royal hover:underline">&larr; Back to leads</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-4">
            <div class="panel p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="font-display text-xl font-bold text-navy">{{ $lead->name }}</h2>
                        <p class="text-sm text-slate-500">{{ $lead->phone }} @if($lead->email) &middot; {{ $lead->email }} @endif</p>
                    </div>
                    <span class="{{ ['strong' => 'badge-emerald', 'possible' => 'badge-amber', 'not_yet' => 'badge-slate'][$lead->band->value] }}">{{ $lead->band->value === 'not_yet' ? 'Not yet' : ucfirst($lead->band->value) }}</span>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
                    <div><dt class="text-xs text-slate-500">Program</dt><dd class="font-medium text-slate-700">{{ $lead->program?->name ?? '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Score</dt><dd class="font-medium text-slate-700">{{ $lead->score }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Source</dt><dd class="font-medium text-slate-700">{{ $lead->source ?? '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Assignee</dt><dd class="font-medium text-slate-700">{{ $lead->assignee?->name ?? 'Unassigned' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Created</dt><dd class="font-medium text-slate-700">{{ $lead->created_at?->format('d M Y, H:i') }}</dd></div>
                    <div><dt class="text-xs text-slate-500">UTM</dt><dd class="font-medium text-slate-700">{{ $lead->utm_source ?? '—' }}</dd></div>
                </dl>
            </div>

            <div class="panel p-5">
                <h3 class="mb-4 font-display text-base font-bold text-navy">Eligibility answers</h3>
                <dl class="grid gap-2 text-sm sm:grid-cols-2">
                    @forelse (($lead->answers ?? []) as $key => $value)
                        <div class="rounded-lg bg-slate-50 px-3 py-2">
                            <dt class="text-xs text-slate-500">{{ str_replace('_', ' ', $key) }}</dt>
                            <dd class="text-slate-700">{{ is_array($value) ? implode(', ', $value) : $value }}</dd>
                        </div>
                    @empty
                        <p class="text-slate-500">No answers captured.</p>
                    @endforelse
                </dl>
            </div>

            <div class="panel p-5">
                <h3 class="mb-4 font-display text-base font-bold text-navy">Activity &amp; notes</h3>
                <ul class="space-y-3">
                    @forelse ($lead->notes as $note)
                        <li class="rounded-lg border border-slate-100 bg-slate-50 px-4 py-3">
                            <p class="text-sm text-slate-700">{{ $note->note }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $note->user?->name ?? 'System' }} &middot; {{ $note->created_at?->diffForHumans() }}
                                @if ($note->follow_up_at) &middot; follow-up {{ $note->follow_up_at->format('d M Y') }} @endif
                            </p>
                        </li>
                    @empty
                        <li class="text-sm text-slate-500">No notes yet.</li>
                    @endforelse
                </ul>

                <form method="POST" action="{{ route('admin.leads.notes.store', $lead) }}" class="mt-4 space-y-3 border-t border-slate-100 pt-4">
                    @csrf
                    <textarea name="note" rows="3" required placeholder="Add a note…"
                              class="ctl"></textarea>
                    <div class="flex items-center gap-3">
                        <input type="date" name="follow_up_at" class="ctl">
                        <button class="abtn abtn-primary">Add note</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-4">
            <div class="panel p-5">
                <h3 class="mb-4 font-display text-base font-bold text-navy">Pipeline</h3>
                <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="ctl-label">Status</label>
                        <select name="status" class="ctl">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected($lead->status === $status)>{{ ucfirst($status->value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="ctl-label" for="assigned_to">Assigned to</label>
                        <select name="assigned_to" id="assigned_to" class="ctl">
                            <option value="">Unassigned</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected((int) old('assigned_to', $lead->assigned_to) === $user->id)>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="ctl-label">Source</label>
                        <input type="text" name="source" value="{{ old('source', $lead->source) }}"
                               class="ctl">
                    </div>
                    <button class="abtn abtn-primary w-full">Save changes</button>
                </form>
            </div>
        </div>
    </div>
@endsection
