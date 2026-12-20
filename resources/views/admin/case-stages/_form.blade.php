@php($stage = $stage ?? null)

@if ($errors->any())
    <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="space-y-4">
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Program</label>
        <select name="program_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All programs</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected(old('program_id', $stage?->program_id) == $program->id)>{{ $program->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Stage name</label>
        <input name="name" value="{{ old('name', $stage?->name) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Message shown to client</label>
        <textarea name="client_message" rows="3"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('client_message', $stage?->client_message) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Sort order</label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $stage?->sort_order ?? 0) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
</div>
