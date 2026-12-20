<div class="grid gap-4 sm:grid-cols-2">
    <x-admin.field name="country_id" label="Country" required>
        <option value="">Choose a country</option>
        @foreach ($countries as $country)<option value="{{ $country->id }}" @selected((int) old('country_id', $program?->country_id) === $country->id)>{{ $country->name }}</option>@endforeach
    </x-admin.field>
    <x-admin.field name="service_id" label="Service" hint="Enquiries about this programme are filed under this service.">
        <option value="">None</option>
        @foreach ($services as $service)<option value="{{ $service->id }}" @selected((int) old('service_id', $program?->service_id) === $service->id)>{{ $service->name }}</option>@endforeach
    </x-admin.field>
    <x-admin.field name="name" label="Name" :value="$program?->name" required maxlength="150" />
    <x-admin.field name="slug" label="Web address" :value="$program?->slug" maxlength="150" hint="Empty makes one from the name." />
    <x-admin.field name="code" label="Short code" :value="$program?->code" required maxlength="20" hint="Shown on the departure board, for example AEWV." />
    <x-admin.field name="sort_order" label="Order on the website" type="number" :value="$program?->sort_order ?? 0" min="0" />
    <x-admin.field name="summary" label="Summary" rows="3" :value="$program?->summary" maxlength="500" wide />
    <x-admin.field name="checklist" label="Document checklist" rows="8" :value="implode(PHP_EOL, $program?->checklist ?? [])" hint="One document per line. Clients tick these off on the programme page." wide />
    <x-admin.toggle name="is_active" label="Show on the website" :on="$program?->is_active ?? true" />
</div>
<x-admin.seo :model="$program" :path="'programs/'.($program?->slug ?? 'your-programme')" />
