@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Name</label>
        <input type="text" name="name" value="{{ old('name', $story?->name) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Program</label>
        <select name="program_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">— None —</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected(old('program_id', $story?->program_id) == $program->id)>{{ $program->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Country</label>
        <select name="country_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">— None —</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected(old('country_id', $story?->country_id) == $country->id)>{{ $country->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Proof media</label>
        <input type="text" name="proof_media" value="{{ old('proof_media', $story?->proof_media) }}" maxlength="255"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Consent date</label>
        <input type="date" name="consent_at" value="{{ old('consent_at', $story?->consent_at?->format('Y-m-d')) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $story?->sort_order ?? 0) }}" min="0"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-slate-600">Summary</label>
        <textarea name="summary" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('summary', $story?->summary) }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $story?->is_published ?? true)) class="rounded border-slate-300">
        Published
    </label>
</div>
