<div class="grid gap-4 sm:grid-cols-2">
    <x-admin.field name="name" label="Name" :value="$member?->name" required maxlength="120" />
    <x-admin.field name="role" label="Role" :value="$member?->role" required maxlength="120" />
    <x-admin.field name="bio" label="A line about them" rows="3" :value="$member?->bio" maxlength="1000" wide />
    <x-admin.picture name="photo" label="Photo" :current="$member?->photo" hint="JPG, PNG or WebP, up to 5 MB, at least 300 by 300." />
    <x-admin.field name="sort_order" label="Order on the website" type="number" :value="$member?->sort_order ?? 0" min="0" />
</div>
