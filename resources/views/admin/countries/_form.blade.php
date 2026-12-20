<div class="grid gap-4 sm:grid-cols-2">
    <x-admin.field name="name" label="Name" :value="$country?->name" required maxlength="120" />
    <x-admin.field name="slug" label="Web address" :value="$country?->slug" maxlength="120" hint="Empty makes one from the name." />
    <x-admin.field name="flag" label="Two-letter code" :value="$country?->flag" required maxlength="2" hint="nz, ie, au and us have their own photo." />
    <x-admin.field name="sort_order" label="Order on the website" type="number" :value="$country?->sort_order ?? 0" min="0" />
    <x-admin.field name="summary" label="Summary" rows="3" :value="$country?->summary" maxlength="500" wide />
    <x-admin.toggle name="is_active" label="Show on the website" :on="$country?->is_active ?? true" />
</div>
<x-admin.seo :model="$country" :path="'countries/'.($country?->slug ?? 'your-country')" />
