@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'size' => 'md',
    'icon' => null,
    'iconAfter' => null,
])

@php
    $variants = [
        'primary' => 'btn-primary',
        'gold' => 'btn-gold',
        'outline' => 'btn-outline',
        'ghost-light' => 'btn-ghost-light',
        'whatsapp' => 'btn-whatsapp',
    ];
    $classes = trim(($variants[$variant] ?? $variants['primary']).' '.($size === 'sm' ? 'btn-sm' : ''));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="h-4 w-4 shrink-0" />@endif
        <span>{{ $slot }}</span>
        @if ($iconAfter)<x-icon :name="$iconAfter" class="h-4 w-4 shrink-0 rtl-flip" />@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="h-4 w-4 shrink-0" />@endif
        <span>{{ $slot }}</span>
        @if ($iconAfter)<x-icon :name="$iconAfter" class="h-4 w-4 shrink-0 rtl-flip" />@endif
    </button>
@endif
