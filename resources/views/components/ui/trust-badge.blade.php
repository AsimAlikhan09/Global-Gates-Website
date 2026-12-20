@props(['icon' => 'shield', 'title', 'text' => null, 'light' => false])

<div {{ $attributes->merge(['class' => 'flex items-start gap-3 ' . ($light ? 'text-slate-200' : 'text-muted')]) }}>
    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg {{ $light ? 'bg-white/10 text-gold-soft' : 'bg-ice text-royal' }}">
        <x-icon :name="$icon" class="h-5 w-5" />
    </span>
    <div>
        <p class="text-sm font-semibold {{ $light ? 'text-white' : 'text-navy' }}">{{ $title }}</p>
        @if ($text)<p class="mt-0.5 text-xs leading-relaxed">{{ $text }}</p>@endif
    </div>
</div>
