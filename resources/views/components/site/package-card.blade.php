@props(['package', 'index' => 0])
{{-- A package as a ticket: what you get on top, price and enquiry on the stub. --}}
<li @class(['package reveal', 'is-featured' => $package->is_featured]) style="transition-delay: {{ $index * 70 }}ms">
    <div class="flex-1 p-6 sm:p-7">
        @if ($package->is_featured)<p class="mb-3 inline-flex items-center gap-1.5 rounded-full bg-gold-soft px-3 py-1 text-sm font-bold text-navy"><x-icon name="star" class="h-4 w-4" />{{ __('site.recommended') }}</p>@endif
        <h3 class="font-display text-2xl font-extrabold leading-tight" dir="auto">{{ $package->tr('name') }}</h3>
        @if ($package->tr('summary'))<p class="package-text mt-2 leading-relaxed" dir="auto">{{ $package->tr('summary') }}</p>@endif
        <ul class="mt-5 space-y-2.5">
            @foreach ($package->tr('features') ?? [] as $feature)<li class="flex gap-2.5" dir="auto"><x-icon name="check" class="package-tick mt-0.5 h-5 w-5 shrink-0" stroke="2.5" /><span>{{ $feature }}</span></li>@endforeach
        </ul>
    </div>
    <div class="package-stub p-6 sm:p-7">
        <p class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
            <span class="font-display text-2xl font-extrabold" dir="ltr">{{ $package->priceLabel() ?? __('site.price_on_request') }}</span>
            @if ($package->tr('duration'))<span class="package-text inline-flex items-center gap-1.5 text-sm"><x-icon name="clock" class="h-4 w-4" />{{ $package->tr('duration') }}</span>@endif
        </p>
        <a href="{{ route('contact.create', ['service' => $package->service_id, 'package' => $package->id]) }}" class="{{ $package->is_featured ? 'btn-gold' : 'btn-primary' }} mt-5 w-full" aria-label="{{ __('site.package_ask') }}: {{ $package->tr('name') }}">{{ __('site.package_ask') }}</a>
    </div>
</li>
