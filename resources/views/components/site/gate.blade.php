@props(['scene' => null, 'eager' => false, 'src' => null])
{{-- An arched window onto a destination: the photo when public/images/photos/{scene}-sm.webp exists, else the illustration. --}}
@php
    $known = \App\Enums\Scene::tryFrom((string) $scene)?->value ?? 'default';
    $photo = $src || is_file(public_path("images/photos/{$known}-xs.webp"));
    $file = $src ? \App\Services\ImageService::small($src) : ($photo ? "images/photos/{$known}-xs.webp" : "images/scenes/{$known}.svg");
@endphp
<span {{ $attributes->class(['gate']) }}>
    <img src="{{ versioned($file) }}" @class(['!object-center' => $photo])
         alt="" width="480" height="640" decoding="async" @unless ($eager) loading="lazy" @endunless>
    {{ $slot }}
</span>
