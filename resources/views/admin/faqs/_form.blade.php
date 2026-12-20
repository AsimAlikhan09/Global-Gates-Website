@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Program</label>
        <select name="program_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">— None —</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected(old('program_id', $faq?->program_id) == $program->id)>{{ $program->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $faq?->sort_order ?? 0) }}" min="0"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-slate-600">Question</label>
        <input type="text" name="question" value="{{ old('question', $faq?->question) }}" maxlength="255" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-slate-600">Answer</label>
        <textarea name="answer" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('answer', $faq?->answer) }}</textarea>
    </div>
</div>
