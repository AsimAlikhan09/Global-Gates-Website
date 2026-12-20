@props(['scene', 'later' => false, 'lazy' => false, 'src' => null])
{{-- Full-bleed destination photo. Falls back to the illustrated scene until public/images/photos/{scene}.webp exists. --}}
@php
    $file = $src ?: "images/photos/{$scene}.webp";
    $real = is_file(public_path($file));
    $large = versioned($real ? $file : "images/scenes/{$scene}.svg");
    $small = $src ? \App\Services\ImageService::small($src) : "images/photos/{$scene}-sm.webp";
    $set = $real ? versioned($small).' 800w, '.$large.' 1600w' : '';
@endphp
<img alt="" decoding="async" sizes="100vw"
     @if ($later) data-src="{{ $large }}" data-srcset="{{ $set }}" @else src="{{ $large }}" @if ($set) srcset="{{ $set }}" @endif @if ($lazy) loading="lazy" @else fetchpriority="high" @endif @endif
     {{ $attributes->class(['is-drawn' => ! $real]) }}>
