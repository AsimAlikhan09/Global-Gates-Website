@extends('layouts.admin')

@section('title', 'Consultation #' . $consultation->id)

@section('content')
    <a href="{{ route('admin.consultations.index') }}" class="mb-4 inline-block text-sm text-royal hover:underline">&larr; Back to consultations</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="panel p-5 lg:col-span-2">
            <h2 class="font-display text-xl font-bold text-navy">{{ $consultation->lead?->name ?? 'Lead' }}</h2>
            <p class="text-sm text-slate-500">
                {{ $consultation->lead?->phone }}
                @if ($consultation->lead?->email) &middot; {{ $consultation->lead->email }} @endif
            </p>

            <dl class="mt-4 grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
                <div><dt class="text-xs text-slate-500">Slot</dt><dd class="font-medium text-slate-700">{{ $consultation->slot_at?->format('d M Y, H:i') }}</dd></div>
                <div><dt class="text-xs text-slate-500">Mode</dt><dd class="font-medium capitalize text-slate-700">{{ $consultation->mode->value }}</dd></div>
                <div><dt class="text-xs text-slate-500">Created</dt><dd class="font-medium text-slate-700">{{ $consultation->created_at?->format('d M Y') }}</dd></div>
            </dl>

            @if ($consultation->lead)
                <a href="{{ route('admin.leads.show', $consultation->lead->id) }}" class="mt-5 inline-block text-sm font-semibold text-royal hover:underline">Open lead record &rarr;</a>
            @endif
        </div>

        <div class="panel p-5">
            <h3 class="mb-4 font-display text-base font-bold text-navy">Manage</h3>
            <form method="POST" action="{{ route('admin.consultations.update', $consultation) }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <div>
                    <label class="ctl-label">Status</label>
                    <select name="status" class="ctl">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($consultation->status === $status)>{{ ucfirst($status->value) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ctl-label">Notes</label>
                    <textarea name="notes" rows="4" class="ctl">{{ old('notes', $consultation->notes) }}</textarea>
                </div>
                <button class="abtn abtn-primary w-full">Save changes</button>
            </form>
        </div>
    </div>
@endsection
