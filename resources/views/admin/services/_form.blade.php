<div class="grid gap-4 sm:grid-cols-2">
    <x-admin.field name="name" label="Name" :value="$service?->name" required maxlength="150" />
    <x-admin.field name="name_ur" label="Name in Urdu" :value="$service?->name_ur" maxlength="150" dir="rtl" hint="Empty shows the English name." />
    <x-admin.field name="slug" label="Web address" :value="$service?->slug" maxlength="150" hint="Empty makes one from the name." />
    <x-admin.field name="sort_order" label="Order on the website" type="number" :value="$service?->sort_order ?? 0" min="0" />
    <x-admin.field name="summary" label="Short summary" rows="3" :value="$service?->summary" required maxlength="500" />
    <x-admin.field name="summary_ur" label="Short summary in Urdu" rows="3" :value="$service?->summary_ur" maxlength="500" dir="rtl" />
    <x-admin.field name="body" label="About this service" rows="6" :value="$service?->body" hint="Leave an empty line between paragraphs." />
    <x-admin.field name="body_ur" label="About this service in Urdu" rows="6" :value="$service?->body_ur" dir="rtl" />
    <x-admin.field name="highlights" label="What is included" rows="5" :value="implode(PHP_EOL, $service?->highlights ?? [])" hint="One per line." />
    <x-admin.field name="highlights_ur" label="What is included, in Urdu" rows="5" :value="implode(PHP_EOL, $service?->highlights_ur ?? [])" dir="rtl" />
    <fieldset class="sm:col-span-2">
        <legend class="ctl-label">Icon</legend>
        <div class="flex flex-wrap gap-2">
            @foreach (\App\Models\Service::ICONS as $icon)
                <label class="pick" title="{{ Str::headline($icon) }}"><input type="radio" name="icon" value="{{ $icon }}" required aria-label="{{ Str::headline($icon) }}" @checked(old('icon', $service?->icon ?? 'globe') === $icon)><x-icon :name="$icon" class="h-6 w-6" /></label>
            @endforeach
        </div>
    </fieldset>
    <fieldset class="sm:col-span-2">
        <legend class="ctl-label">Photo</legend>
        <x-admin.scenes :value="$service?->scene ?? 'pk'" />
    </fieldset>
    <x-admin.toggle name="is_active" label="Show on the website" :on="$service?->is_active ?? true" />
</div>
<x-admin.seo :model="$service" :path="'services/'.($service?->slug ?? 'your-service')" />
