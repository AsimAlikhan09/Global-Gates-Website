@props(['variant' => 'info', 'title' => null, 'icon' => null])

@php
    $map = [
        'info' => ['wrap' => 'border-sky-200 bg-sky-50 text-sky-900', 'icon' => 'info', 'glyph' => 'text-sky'],
        'success' => ['wrap' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'icon' => 'check', 'glyph' => 'text-emerald'],
        'warning' => ['wrap' => 'border-amber-200 bg-amber-50 text-amber-900', 'icon' => 'warning', 'glyph' => 'text-amber'],
        'error' => ['wrap' => 'border-rose-200 bg-rose-50 text-rose-800', 'icon' => 'warning', 'glyph' => 'text-rose'],
    ];
    $style = $map[$variant] ?? $map['info'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-xl border p-4 text-sm ' . $style['wrap']]) }}
     role="{{ $variant === 'error' ? 'alert' : 'status' }}">
    <x-icon :name="$icon ?? $style['icon']" class="mt-0.5 h-5 w-5 shrink-0 {{ $style['glyph'] }}" />
    <div>
        @if ($title)<p class="font-semibold">{{ $title }}</p>@endif
        <div class="{{ $title ? 'mt-0.5' : '' }}">{{ $slot }}</div>
    </div>
</div>
