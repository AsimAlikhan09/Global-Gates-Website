@props(['band' => 'strong', 'size' => 'lg', 'animate' => true])

@php
    // Ink-stamp reveal: STRONG / POSSIBLE / NOT YET.
    $map = [
        'strong' => ['label' => __('ui.band_strong'), 'class' => 'stamp-emerald'],
        'possible' => ['label' => __('ui.band_possible'), 'class' => 'stamp-amber'],
        'not_yet' => ['label' => __('ui.band_not_yet'), 'class' => 'stamp-rose'],
    ];
    $style = $map[$band] ?? $map['strong'];
    $sizes = [
        'sm' => 'text-sm px-4 py-3 min-w-[7rem]',
        'lg' => 'text-2xl px-8 py-6 min-w-[11rem]',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'stamp ' . $style['class'] . ' ' . $sizes[$size] . ($animate ? ' anim-stamp' : '')]) }}
     role="img" aria-label="{{ $style['label'] }}">
    <span>{{ $style['label'] }}</span>
    <span class="mt-1 block text-[10px] font-semibold tracking-widest opacity-70">GLOBAL GATES</span>
</div>
