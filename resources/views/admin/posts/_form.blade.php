@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="ctl-label">Title</label>
        <input type="text" name="title" value="{{ old('title', $post?->title) }}" required
               class="ctl">
    </div>
    <div>
        <label class="ctl-label">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $post?->slug) }}" required
               class="ctl">
    </div>
    <div class="sm:col-span-2">
        <label class="ctl-label">Excerpt</label>
        <textarea name="excerpt" rows="2" maxlength="500" class="ctl">{{ old('excerpt', $post?->excerpt) }}</textarea>
    </div>
    <div class="sm:col-span-2">
        <label class="ctl-label">Body</label>
        <textarea name="body" rows="8" required class="ctl">{{ old('body', $post?->body) }}</textarea>
    </div>
    <div>
        <label class="ctl-label">Published at</label>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($post?->published_at)->format('Y-m-d\TH:i')) }}"
               class="ctl">
    </div>
</div>
