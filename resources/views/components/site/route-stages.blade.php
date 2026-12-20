@props(['names', 'at' => 0])
{{-- A flight along named stages; the plane sits at the current one. --}}
@php $last = max(count($names) - 1, 1); @endphp
<div {{ $attributes->class(['flight flight-fixed']) }} style="--p:{{ round(max($at, 0) / $last, 4) }}; --n:{{ $last }}">
    <div class="flight-track">
        <span class="flight-done"></span>
        @foreach ($names as $name)
            <span class="flight-stop {{ $loop->index < $at ? 'is-past' : ($loop->index === $at ? 'is-now' : '') }} {{ $loop->last ? 'is-last' : '' }}" style="--i:{{ $loop->index }}"><i></i><span class="flight-label">{{ $name }}</span></span>
        @endforeach
        <span class="flight-plane"><x-icon name="plane" class="h-6 w-6 rtl-flip" /></span>
    </div>
</div>
