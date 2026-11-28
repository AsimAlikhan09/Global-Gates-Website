@props(['class' => ''])

{{-- Vertical route line for stage progress; page supplies <x-ui.timeline-item> children. --}}
<ol {{ $attributes->merge(['class' => 'relative space-y-6 ' . $class]) }}>
    {{ $slot }}
</ol>
