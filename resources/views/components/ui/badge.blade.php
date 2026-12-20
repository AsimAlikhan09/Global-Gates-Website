@props(['variant' => 'ice', 'icon' => null])

@php
    $variants = [
        'ice' => 'badge-ice',
        'gold' => 'badge-gold',
        'emerald' => 'badge-emerald',
        'amber' => 'badge-amber',
        'rose' => 'badge-rose',
        'slate' => 'badge-slate',
    ];
@endphp

<span {{ $attributes->merge(['class' => $variants[$variant] ?? $variants['ice']]) }}>
    @if ($icon)<x-icon :name="$icon" class="h-3.5 w-3.5" />@endif
    {{ $slot }}
</span>
