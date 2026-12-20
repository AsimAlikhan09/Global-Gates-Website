@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Title</label>
        <input type="text" name="title" value="{{ old('title', $post?->title) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $post?->slug) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-slate-600">Excerpt</label>
        <textarea name="excerpt" rows="2" maxlength="500" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('excerpt', $post?->excerpt) }}</textarea>
    </div>
    <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-slate-600">Body</label>
        <textarea name="body" rows="8" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('body', $post?->body) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Published at</label>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($post?->published_at)->format('Y-m-d\TH:i')) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
</div>
