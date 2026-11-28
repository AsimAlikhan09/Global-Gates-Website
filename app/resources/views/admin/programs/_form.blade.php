@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-slate-600">Country</label>
        <select name="country_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Select a country</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected(old('country_id', $program?->country_id) == $country->id)>{{ $country->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Name</label>
        <input type="text" name="name" value="{{ old('name', $program?->name) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $program?->slug) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Code</label>
        <input type="text" name="code" value="{{ old('code', $program?->code) }}" maxlength="20"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $program?->sort_order ?? 0) }}" min="0"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-slate-600">Summary</label>
        <textarea name="summary" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('summary', $program?->summary) }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program?->is_active ?? true)) class="rounded border-slate-300">
        Active
    </label>
</div>
