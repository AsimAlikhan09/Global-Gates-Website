@props(['scene', 'later' => false, 'lazy' => false])
{{-- Full-bleed destination photo. Falls back to the illustrated scene until public/images/photos/{scene}.webp exists. --}}
@php
    $real = is_file(public_path("images/photos/{$scene}.webp"));
    $large = asset($real ? "images/photos/{$scene}.webp" : "images/scenes/{$scene}.svg");
    $set = $real ? asset("images/photos/{$scene}-sm.webp").' 800w, '.$large.' 1600w' : '';
@endphp
<img alt="" decoding="async" sizes="100vw"
     @if ($later) data-src="{{ $large }}" data-srcset="{{ $set }}" @else src="{{ $large }}" @if ($set) srcset="{{ $set }}" @endif @if ($lazy) loading="lazy" @else fetchpriority="high" @endif @endif
     {{ $attributes->class(['is-drawn' => ! $real]) }}>
