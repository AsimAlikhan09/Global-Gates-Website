@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Program</label>
        <select name="program_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Select a program…</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected(old('program_id', $form?->program_id) == $program->id)>{{ $program->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Version</label>
        <input type="number" name="version" value="{{ old('version', $form?->version ?? 1) }}" min="1" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $form?->is_active ?? true)) class="rounded border-slate-300">
        Active
    </label>
</div>
