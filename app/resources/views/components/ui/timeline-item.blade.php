@props(['state' => 'pending', 'title', 'message' => null, 'timestamp' => null])

@php
    $dotClasses = [
        'done' => 'stage-dot stage-dot-done',
        'current' => 'stage-dot stage-dot-current',
        'pending' => 'stage-dot',
    ];
    $dot = $dotClasses[$state] ?? $dotClasses['pending'];
@endphp

<li {{ $attributes->merge(['class' => 'relative ps-14']) }}>
    @if ($state !== 'done')
        <span class="stage-connector start-[1.05rem]"></span>
    @endif

    <span class="absolute start-0 top-0 grid place-items-center">
        <span class="{{ $dot }}">
            @if ($state === 'done')
                <x-icon name="check" class="h-4 w-4" />
            @elseif ($state === 'current')
                <span class="relative flex h-2.5 w-2.5">
                    <span class="absolute inline-flex h-full w-full rounded-full bg-royal/40 anim-pin"></span>
                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-royal"></span>
                </span>
            @else
                <span class="h-1.5 w-1.5 rounded-full bg-slate-300"></span>
            @endif
        </span>
    </span>

    <p class="font-display text-base font-bold {{ $state === 'pending' ? 'text-slate-400' : 'text-navy' }}">{{ $title }}</p>
    @if ($message)<p class="mt-1 text-sm {{ $state === 'pending' ? 'text-slate-400' : 'text-muted' }}">{{ $message }}</p>@endif
    @if ($timestamp)<p class="mt-1 text-xs text-slate-400 num">{{ $timestamp }}</p>@endif
</li>
