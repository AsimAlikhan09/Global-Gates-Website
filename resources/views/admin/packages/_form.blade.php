<div class="grid gap-4 sm:grid-cols-2">
    <x-admin.field name="service_id" label="Service" required wide>
        <option value="">Choose a service</option>
        @foreach ($services as $service)<option value="{{ $service->id }}" @selected((int) old('service_id', $package?->service_id ?? request('service')) === $service->id)>{{ $service->name }}</option>@endforeach
    </x-admin.field>
    <x-admin.field name="name" label="Name" :value="$package?->name" required maxlength="150" />
    <x-admin.field name="name_ur" label="Name in Urdu" :value="$package?->name_ur" maxlength="150" dir="rtl" hint="Empty shows the English name." />
    <div class="grid grid-cols-[6.5rem_1fr] gap-3">
        <x-admin.field name="currency" label="Currency" required>
            @foreach (\App\Models\Package::CURRENCIES as $currency)<option @selected(old('currency', $package?->currency ?? 'PKR') === $currency)>{{ $currency }}</option>@endforeach
        </x-admin.field>
        <x-admin.field name="price" label="Price" type="number" :value="$package?->price" min="0" step="0.01" />
    </div>
    <x-admin.field name="sort_order" label="Order on the website" type="number" :value="$package?->sort_order ?? 0" min="0" />
    <p class="-mt-2 text-sm text-muted sm:col-span-2">Leave the price empty to show “Price on request”.</p>
    <x-admin.field name="duration" label="How long it takes" :value="$package?->duration" maxlength="60" placeholder="2 to 3 weeks" />
    <x-admin.field name="duration_ur" label="How long it takes, in Urdu" :value="$package?->duration_ur" maxlength="60" dir="rtl" />
    <x-admin.field name="summary" label="Who it is for" rows="3" :value="$package?->summary" maxlength="500" />
    <x-admin.field name="summary_ur" label="Who it is for, in Urdu" rows="3" :value="$package?->summary_ur" maxlength="500" dir="rtl" />
    <x-admin.field name="features" label="What the client gets" rows="6" :value="implode(PHP_EOL, $package?->features ?? [])" hint="One per line." />
    <x-admin.field name="features_ur" label="What the client gets, in Urdu" rows="6" :value="implode(PHP_EOL, $package?->features_ur ?? [])" dir="rtl" />
    <x-admin.toggle name="is_featured" label="Mark as recommended" :on="$package?->is_featured ?? false" />
    <x-admin.toggle name="is_active" label="Show on the website" :on="$package?->is_active ?? true" />
</div>
