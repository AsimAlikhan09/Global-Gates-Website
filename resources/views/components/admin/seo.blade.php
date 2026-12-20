@props(['model' => null, 'path', 'from' => 'name'])
{{-- How the page looks in Google. Empty fields fall back to the title and summary. --}}
<fieldset class="mt-8 border-t border-line pt-6" x-data="{ title: @js((string) old('meta_title', $model?->meta_title)), text: @js((string) old('meta_description', $model?->meta_description)) }">
    <legend class="sr-only">Search engines</legend>
    <h3 class="panel-title text-lg">In Google</h3>
    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <div class="space-y-4">
            <x-admin.field name="meta_title" label="Search title" maxlength="120" x-model="title" hint="Best under 60 letters. Empty uses the name." />
            <x-admin.field name="meta_description" label="Search description" rows="3" maxlength="300" x-model="text" hint="Best under 155 letters. Empty uses the summary." />
        </div>
        <div class="self-start rounded-xl border border-line p-4" aria-hidden="true">
            <p class="truncate text-sm text-muted">{{ url($path) }}</p>
            <p class="mt-1 break-words text-lg leading-snug text-royal" x-text="(title || {{ Js::from($model?->{$from} ?? 'Your title') }}).slice(0, 60)"></p>
            <p class="mt-1 break-words text-sm text-muted" x-text="(text || {{ Js::from($model?->summary ?? $model?->excerpt ?? 'Your summary appears here.') }}).slice(0, 155)"></p>
        </div>
    </div>
</fieldset>
