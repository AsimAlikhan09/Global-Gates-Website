@props(['dark' => false, 'flush' => false])

<div {{ $attributes->merge(['class' => 'ticket' . ($dark ? ' ticket-dark border-white/10 bg-navy text-white' : '') . ($flush ? ' overflow-hidden' : '')]) }}>
    {{ $slot }}
</div>
