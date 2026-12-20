@props([
    'code' => 'GG',
    'destination',
    'meta' => null,
    'href' => null,
    'cta' => null,
    'delay' => 0,
])

<div {{ $attributes->merge(['class' => 'departure-row reveal flex flex-wrap items-center gap-x-4 gap-y-3']) }} style="transition-delay: {{ (int) $delay }}ms">
    <span class="flap-cell" aria-hidden="true">{{ $code }}</span>

    <div class="min-w-0 flex-1">
        <p class="font-display text-base font-bold tracking-tight text-white sm:text-lg">{{ $destination }}</p>
        @if ($meta)
            <p class="mt-0.5 text-xs text-slate-300 sm:truncate sm:text-sm">{{ $meta }}</p>
        @endif
    </div>

    @if ($href)
        <a href="{{ $href }}"
           class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-full border border-white/20 px-4 text-xs font-semibold text-white transition hover:border-gold hover:bg-white/10 group-hover:border-gold group-hover:text-gold-soft sm:w-auto">
            {{ $cta ?? __('ui.cta_board') }}
            <x-icon name="arrow-right" class="h-4 w-4 rtl-flip" />
        </a>
    @else
        {{ $slot }}
    @endif
</div>
