@props(['scene', 'icon' => null, 'title', 'text' => null, 'index' => 0, 'href' => null])
{{-- A tall photo gate that carries a heading and a line of copy. --}}
<li {{ $attributes->class(['arch-card reveal']) }} style="transition-delay: {{ $index * 80 }}ms">
    <x-site.gate :scene="$scene" class="h-full w-full" />
    <div class="arch-card-text">
        @if ($icon)<x-icon :name="$icon" class="mb-3 h-8 w-8 text-gold-soft" />@endif
        <h3 class="font-display text-2xl font-extrabold leading-tight">@if ($href)<a href="{{ $href }}" class="after:absolute after:inset-0 after:-top-[14rem]">{{ $title }}</a>@else{{ $title }}@endif</h3>
        @if ($text)<p class="mt-2 leading-relaxed text-slate-100">{{ $text }}</p>@endif
    </div>
</li>
