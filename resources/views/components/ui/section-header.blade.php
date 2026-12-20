@props(['eyebrow' => null, 'title', 'lead' => null, 'align' => 'start', 'light' => false, 'level' => 2])

@php
    $alignClass = $align === 'center' ? 'text-center mx-auto items-center' : 'text-start';
@endphp

<div {{ $attributes->merge(['class' => "flex max-w-2xl flex-col {$alignClass}"]) }}>
    @if ($eyebrow)
        <span class="{{ $light ? 'eyebrow-light' : 'eyebrow' }}">{{ $eyebrow }}</span>
    @endif
    <h{{ $level }} class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl {{ $light ? 'text-white' : 'text-navy' }}">
        {{ $title }}
    </h{{ $level }}>
    @if ($lead)
        <p class="mt-4 text-body-lg {{ $light ? 'text-slate-200' : 'text-muted' }}">{{ $lead }}</p>
    @endif
    {{ $slot }}
</div>
