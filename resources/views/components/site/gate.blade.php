@props(['scene' => null, 'eager' => false])
{{-- An arched window onto a destination: the photo when public/images/photos/{scene}-sm.webp exists, else the illustration. --}}
@php
    $known = in_array($scene, ['nz', 'ie', 'au', 'us', 'pk'], true) ? $scene : 'default';
    $photo = is_file(public_path("images/photos/{$known}-sm.webp"));
@endphp
<span {{ $attributes->class(['gate']) }}>
    <img src="{{ asset($photo ? "images/photos/{$known}-sm.webp" : "images/scenes/{$known}.svg") }}" @class(['!object-center' => $photo])
         alt="" width="480" height="640" decoding="async" @unless ($eager) loading="lazy" @endunless>
    {{ $slot }}
</span>
