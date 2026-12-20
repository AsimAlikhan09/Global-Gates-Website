@props(['services', 'lead' => null])
{{-- Service, then only the packages of that service. --}}
<div class="grid gap-4 sm:col-span-2 sm:grid-cols-2" x-data="{ service: @js((string) old('service_id', $lead?->service_id)) }">
    <x-admin.field name="service_id" label="Service" x-model="service">
        <option value="">Not decided</option>
        @foreach ($services as $service)<option value="{{ $service->id }}">{{ $service->name }}</option>@endforeach
    </x-admin.field>
    <div>
        <label class="ctl-label" for="package_id">Package</label>
        <select class="ctl" disabled x-show="! service" aria-label="Package"><option>Choose a service first</option></select>
        @foreach ($services as $service)
            <template x-if="service === '{{ $service->id }}'">
                <select name="package_id" id="package_id" class="ctl">
                    <option value="">{{ $service->packages->isEmpty() ? 'No packages in this service' : 'Not decided' }}</option>
                    @foreach ($service->packages as $package)<option value="{{ $package->id }}" @selected((int) old('package_id', $lead?->package_id) === $package->id)>{{ $package->name }}</option>@endforeach
                </select>
            </template>
        @endforeach
        <template x-if="! service"><input type="hidden" name="package_id" value=""></template>
        @error('package_id')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
    </div>
</div>
