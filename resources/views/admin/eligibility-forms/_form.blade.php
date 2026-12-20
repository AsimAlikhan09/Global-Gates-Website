@if ($form && $answered)
    <p class="mb-5 flex gap-3 rounded-xl bg-ice p-4 text-sm text-navy"><x-icon name="info" class="h-5 w-5 shrink-0 text-royal" />Clients have already answered version {{ $form->version }}. Your changes are saved as the next version, so their results stay correct.</p>
@endif
<div class="grid items-end gap-4 sm:grid-cols-2">
    <x-admin.field name="program_id" label="Visa programme" required>
        <option value="">Choose a programme</option>
        @foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) old('program_id', $form?->program_id) === $program->id)>{{ $program->name }}</option>@endforeach
    </x-admin.field>
    <x-admin.toggle name="is_active" label="Use this form on the website" :on="$form?->is_active ?? true" />
</div>

{{-- Questions: each answer can count towards the score or not --}}
<div class="mt-8 border-t border-line pt-6" x-data="questionEditor({{ Js::from(old('fields', $form?->fields->toJson() ?? '[]')) }})">
    <div class="flex flex-wrap items-baseline justify-between gap-3">
        <h3 class="panel-title text-lg">Questions</h3>
        <p class="text-sm" :class="total === 100 ? 'text-emerald-700' : 'text-amber-700'">Points add up to <strong x-text="total"></strong><span x-show="total !== 100">. Aim for 100.</span></p>
    </div>
    <input type="hidden" name="fields" :value="JSON.stringify(payload)">
    @error('fields')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
    <div class="mt-4 space-y-4">
        <template x-for="(q, i) in questions" :key="q.id">
            <fieldset class="rounded-xl border border-line p-4 sm:p-5">
                <legend class="sr-only" x-text="'Question ' + (i + 1)"></legend>
                <div class="grid gap-3 sm:grid-cols-[1fr_11rem_6rem_auto] sm:items-end">
                    <label class="block"><span class="ctl-label" x-text="'Question ' + (i + 1)"></span><input type="text" x-model="q.label" required maxlength="255" class="ctl"></label>
                    <label class="block"><span class="ctl-label">Short key</span><input type="text" x-model="q.key" required maxlength="60" pattern="[A-Za-z0-9_\-]+" title="Letters, numbers, dashes and underscores" class="ctl"></label>
                    <label class="block"><span class="ctl-label">Points</span><input type="number" x-model.number="q.weight" required min="0" max="100" class="ctl"></label>
                    <button type="button" @click="questions.splice(i, 1)" class="abtn abtn-quiet" :aria-label="'Remove question ' + (i + 1)"><x-icon name="x" class="h-4 w-4" /></button>
                </div>
                <p class="ctl-label mt-4">Answers. Tick the ones that earn the points.</p>
                <div class="grid gap-2 sm:grid-cols-2">
                    <template x-for="(o, j) in q.options" :key="j">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" x-model="o.good" class="h-5 w-5 rounded border-slate-300" :aria-label="'Answer ' + (j + 1) + ' earns the points'">
                            <input type="text" x-model="o.value" required maxlength="100" class="ctl" :aria-label="'Answer ' + (j + 1)">
                            <button type="button" x-show="q.options.length > 2" @click="q.options.splice(j, 1)" class="grid h-10 w-10 shrink-0 place-items-center rounded-lg text-muted hover:bg-slate-100" aria-label="Remove answer"><x-icon name="x" class="h-4 w-4" /></button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="q.options.push({ value: '', good: false })" class="mt-3 min-h-[36px] text-sm font-semibold text-royal hover:underline">Add an answer</button>
            </fieldset>
        </template>
    </div>
    <button type="button" @click="add()" class="abtn abtn-quiet mt-4">Add a question</button>
</div>

@push('scripts')
    <script>
        function questionEditor(json) {
            var id = 0;
            return {
                questions: (typeof json === 'string' ? JSON.parse(json) : json).map(function (f) {
                    return { id: id++, key: f.key, label: f.label, weight: f.weight, options: (f.options || ['', '']).map(function (value) { return { value: value, good: ((f.rules || {}).qualifying || []).includes(value) }; }) };
                }),
                get total() { return this.questions.reduce(function (sum, q) { return sum + (Number(q.weight) || 0); }, 0); },
                get payload() {
                    return this.questions.map(function (q, i) {
                        return {
                            key: q.key, label: q.label, type: 'select', weight: q.weight, sort_order: i + 1,
                            options: q.options.map(function (o) { return o.value; }),
                            rules: { qualifying: q.options.filter(function (o) { return o.good; }).map(function (o) { return o.value; }) },
                        };
                    });
                },
                add() { this.questions.push({ id: id++, key: 'question_' + (this.questions.length + 1), label: '', weight: 10, options: [{ value: '', good: true }, { value: '', good: false }] }); },
            };
        }
    </script>
@endpush
