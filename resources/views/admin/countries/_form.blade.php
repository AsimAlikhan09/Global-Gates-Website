@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="ctl-label">Name</label>
        <input type="text" name="name" value="{{ old('name', $country?->name) }}" required
               class="ctl">
    </div>
    <div>
        <label class="ctl-label">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $country?->slug) }}" required
               class="ctl">
    </div>
    <div>
        <label class="ctl-label">Flag code</label>
        <input type="text" name="flag" value="{{ old('flag', $country?->flag) }}" maxlength="8"
               class="ctl">
    </div>
    <div>
        <label class="ctl-label">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $country?->sort_order ?? 0) }}" min="0"
               class="ctl">
    </div>
    <div class="sm:col-span-2">
        <label class="ctl-label">Summary</label>
        <textarea name="summary" rows="3" class="ctl">{{ old('summary', $country?->summary) }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $country?->is_active ?? true)) class="rounded border-slate-300">
        Active
    </label>
</div>
