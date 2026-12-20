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
        <label class="ctl-label">Program</label>
        <select name="program_id" aria-label="Filter by program" class="ctl">
            <option value="">All programs</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected(old('program_id', $stage?->program_id) == $program->id)>{{ $program->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="ctl-label">Stage name</label>
        <input name="name" value="{{ old('name', $stage?->name) }}" required
               class="ctl">
    </div>
    <div>
        <label class="ctl-label">Message shown to client</label>
        <textarea name="client_message" rows="3"
                  class="ctl">{{ old('client_message', $stage?->client_message) }}</textarea>
    </div>
    <div>
        <label class="ctl-label">Sort order</label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $stage?->sort_order ?? 0) }}"
               class="ctl">
    </div>
</div>
