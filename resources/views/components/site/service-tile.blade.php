@props(['service', 'index' => 0])
<li class="service-tile reveal" style="transition-delay: {{ $index * 60 }}ms">
    <x-icon :name="$service->icon" class="h-9 w-9 text-royal" />
    <h3 class="mt-5 font-display text-xl font-extrabold text-navy" dir="auto"><a href="{{ route('services.show', $service->slug) }}" class="after:absolute after:inset-0">{{ $service->tr('name') }}</a></h3>
    <p class="mt-2 flex-1 leading-relaxed text-muted" dir="auto">{{ $service->tr('summary') }}</p>
    @if ($service->packages->isNotEmpty())<p class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-royal">{{ trans_choice('site.package_count', $service->packages->count()) }}<x-icon name="arrow-right" class="h-4 w-4 rtl-flip" /></p>@endif
</li>
