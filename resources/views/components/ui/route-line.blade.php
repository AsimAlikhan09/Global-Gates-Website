@props(['class' => 'h-auto w-full', 'animate' => true])

{{-- Decorative world-route illustration: Pakistan → NZ / IE / AU / US. CSS/SVG only. --}}
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 720 320" fill="none"
     role="img" aria-label="{{ __('ui.route_aria') }}" preserveAspectRatio="xMidYMid meet">
    <defs>
        <linearGradient id="gg-route" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.15"/>
            <stop offset="55%" stop-color="#E3C567" stop-opacity="0.85"/>
            <stop offset="100%" stop-color="#C9A227" stop-opacity="0.35"/>
        </linearGradient>
    </defs>

    {{-- faint latitude/longitude grid --}}
    <g stroke="#ffffff" stroke-opacity="0.06" stroke-width="1">
        <path d="M0 80h720M0 160h720M0 240h720"/>
        <path d="M120 0v320M240 0v320M360 0v320M480 0v320M600 0v320"/>
    </g>

    {{-- arcs --}}
    <g stroke="url(#gg-route)" stroke-width="2" fill="none" stroke-linecap="round">
        <path class="route-path {{ $animate ? 'is-drawn' : '' }}" pathLength="1" d="M96 232 C210 120 300 108 396 150" style="animation-delay:.1s"/>
        <path class="route-path {{ $animate ? 'is-drawn' : '' }}" pathLength="1" d="M96 232 C230 150 340 96 470 120" style="animation-delay:.35s"/>
        <path class="route-path {{ $animate ? 'is-drawn' : '' }}" pathLength="1" d="M96 232 C260 190 420 150 596 176" style="animation-delay:.6s"/>
        <path class="route-path {{ $animate ? 'is-drawn' : '' }}" pathLength="1" d="M96 232 C120 130 150 70 168 44" style="animation-delay:.85s"/>
    </g>

    {{-- origin: Pakistan --}}
    <g>
        <circle cx="96" cy="232" r="7" fill="#C9A227"/>
        <circle cx="96" cy="232" r="7" fill="none" stroke="#C9A227" stroke-opacity="0.5" class="anim-pin" style="transform-origin:96px 232px"/>
        <text x="96" y="264" text-anchor="middle" fill="#ffffff" fill-opacity="0.9" font-family="Inter, sans-serif" font-size="13" font-weight="600">PK</text>
    </g>

    {{-- destinations --}}
    <g fill="#ffffff" fill-opacity="0.92" font-family="Inter, sans-serif" font-size="13" font-weight="600">
        <g>
            <circle cx="396" cy="150" r="4.5" fill="#38BDF8"/>
            <text x="396" y="140" text-anchor="middle">NZ</text>
        </g>
        <g>
            <circle cx="470" cy="120" r="4.5" fill="#38BDF8"/>
            <text x="470" y="110" text-anchor="middle">IE</text>
        </g>
        <g>
            <circle cx="596" cy="176" r="4.5" fill="#E3C567"/>
            <text x="596" y="166" text-anchor="middle">AU</text>
        </g>
        <g>
            <circle cx="168" cy="44" r="4.5" fill="#E3C567"/>
            <text x="168" y="34" text-anchor="middle">US</text>
        </g>
    </g>
</svg>
