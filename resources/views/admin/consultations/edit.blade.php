@extends('layouts.admin')

@section('title', 'Consultation #' . $consultation->id)

@section('content')
    <a href="{{ route('admin.consultations.index') }}" class="mb-4 inline-block text-sm text-royal hover:underline">&larr; Back to consultations</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-2">
            <h2 class="font-display text-xl font-bold text-navy">{{ $consultation->lead?->name ?? 'Lead' }}</h2>
            <p class="text-sm text-slate-500">
                {{ $consultation->lead?->phone }}
                @if ($consultation->lead?->email) &middot; {{ $consultation->lead->email }} @endif
            </p>

            <dl class="mt-4 grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
                <div><dt class="text-xs uppercase text-slate-400">Slot</dt><dd class="font-medium text-slate-700">{{ $consultation->slot_at?->format('d M Y, H:i') }}</dd></div>
                <div><dt class="text-xs uppercase text-slate-400">Mode</dt><dd class="font-medium capitalize text-slate-700">{{ $consultation->mode->value }}</dd></div>
                <div><dt class="text-xs uppercase text-slate-400">Created</dt><dd class="font-medium text-slate-700">{{ $consultation->created_at?->format('d M Y') }}</dd></div>
            </dl>

            @if ($consultation->lead)
                <a href="{{ route('admin.leads.show', $consultation->lead->id) }}" class="mt-5 inline-block text-sm font-semibold text-royal hover:underline">Open lead record &rarr;</a>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="mb-3 font-display text-sm font-bold text-navy">Manage</h3>
            <form method="POST" action="{{ route('admin.consultations.update', $consultation) }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($consultation->status === $status)>{{ ucfirst($status->value) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-600">Notes</label>
                    <textarea name="notes" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('notes', $consultation->notes) }}</textarea>
                </div>
                <button class="w-full rounded-lg bg-navy py-2 text-sm font-semibold text-white">Save changes</button>
            </form>
        </div>
    </div>
@endsection
