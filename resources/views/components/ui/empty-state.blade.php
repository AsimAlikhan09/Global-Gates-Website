@props(['icon' => 'doc', 'title', 'text' => null])

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <span class="grid h-12 w-12 place-items-center rounded-full bg-ice text-royal">
        <x-icon :name="$icon" class="h-6 w-6" />
    </span>
    <p class="font-display text-base font-bold text-navy">{{ $title }}</p>
    @if ($text)<p class="max-w-sm text-sm text-muted">{{ $text }}</p>@endif
    {{ $slot }}
</div>
