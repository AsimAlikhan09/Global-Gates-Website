@props(['services'])
{{-- What the enquiry is about: a service, then one of its packages. --}}
<div class="grid gap-5 sm:grid-cols-2" x-data="{ service: @js((string) old('service_id', request('service'))) }">
    <div>
        <label class="field-label" for="service_id">{{ __('site.service_optional') }}</label>
        <select id="service_id" name="service_id" class="select" x-model="service">
            <option value="">{{ __('ui.not_sure') }}</option>
            @foreach ($services as $service)<option value="{{ $service->id }}" @selected((int) old('service_id', request('service')) === $service->id)>{{ $service->tr('name') }}</option>@endforeach
        </select>
        @error('service_id')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    @foreach ($services as $service)
        @continue($service->packages->isEmpty())
        <template x-if="service === '{{ $service->id }}'">
            <div>
                <label class="field-label" for="package_id">{{ __('site.package_optional') }}</label>
                <select id="package_id" name="package_id" class="select">
                    <option value="">{{ __('ui.not_sure') }}</option>
                    @foreach ($service->packages as $package)<option value="{{ $package->id }}" @selected((int) old('package_id', request('package')) === $package->id)>{{ $package->tr('name') }}@if ($package->priceLabel()) ({{ $package->priceLabel() }})@endif</option>@endforeach
                </select>
                @error('package_id')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </template>
    @endforeach
</div>
