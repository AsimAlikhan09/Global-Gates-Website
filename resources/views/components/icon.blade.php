@props(['name' => 'globe', 'class' => 'h-5 w-5', 'stroke' => '1.75'])

@php
    // 24px grid, 1.75 stroke, round caps, currentColor. Inline SVG only (no icon font).
    $paths = [
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 3 2.6 15 0 18M12 3c-2.6 3-2.6 15 0 18"/>',
        'wallet' => '<path d="M4 7.5A2.5 2.5 0 0 1 6.5 5H18v3"/><path d="M4 7.5V17a2 2 0 0 0 2 2h14V8H6"/><path d="M20 11.5h-4a2 2 0 0 0 0 4h4"/>',
        'handshake' => '<circle cx="8" cy="9" r="2.6"/><circle cx="16" cy="9" r="2.6"/><path d="M3 19c0-3 2.2-5 5-5s5 2 5 5M14.5 14.2c3.600-.8 6.500 1.500 6.500 4.800"/>',
        'settings' => '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
        'passport' => '<rect x="5" y="3" width="14" height="18" rx="2"/><circle cx="12" cy="10" r="2.4"/><path d="M8.5 16.5h7M9 6.5h6"/>',
        'stamp' => '<path d="M9 11a3 3 0 1 1 6 0c0 1.2-.7 1.9-1.3 2.6-.4.4-.7.9-.7 1.4h-2c0-.5-.3-1-.7-1.4C9.7 12.9 9 12.2 9 11Z"/><path d="M6 18h12M5 21h14"/>',
        'plane' => '<path d="M21.5 12c0-1-1.2-1.6-2.4-1.6h-4.6L9.8 3.5H7.9l1.9 6.9H5.6L4 8.2H2.5l1 3.8-1 3.8H4l1.6-2.2h4.2l-1.9 6.9h1.9l4.7-6.9h4.6c1.2 0 2.4-.6 2.4-1.6Z"/>',
        'pin' => '<path d="M12 21s6.5-5.6 6.5-10.5A6.5 6.5 0 0 0 5.5 10.5C5.5 15.4 12 21 12 21Z"/><circle cx="12" cy="10.5" r="2.4"/>',
        'shield' => '<path d="M12 3 5 6v6c0 4.3 3 7.6 7 9 4-1.4 7-4.7 7-9V6l-7-3Z"/><path d="m9.3 12 1.9 1.9L15 10"/>',
        'phone' => '<path d="M6.5 3.5h3l1.5 4-2 1.2a12 12 0 0 0 5.3 5.3l1.2-2 4 1.5v3a1.8 1.8 0 0 1-2 1.8A15.5 15.5 0 0 1 4.7 5.5a1.8 1.8 0 0 1 1.8-2Z"/>',
        'whatsapp' => '<path d="M12 3.5a8.4 8.4 0 0 0-7.2 12.7L3.6 20.5l4.4-1.1A8.4 8.4 0 1 0 12 3.5Z"/><path d="M9 8.6c.5-.1 1 .2 1.3 1 .2.6-.5.9-.5 1.4 0 .6 1.6 2.6 2.6 2.6.5 0 .8-.7 1.4-.5.7.3 1 .8 1 1.3-1.6 1.1-4.7-.9-5.5-2.9-.7-1.6-.6-2.7-.3-2.9Z"/>',
        'arrow-right' => '<path d="M4 12h15M13 6l6 6-6 6"/>',
        'arrow-left' => '<path d="M20 12H5M11 18l-6-6 6-6"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'doc' => '<path d="M7 3h7l4 4v14H7z"/><path d="M14 3v4h4M9.5 12h5M9.5 15.5h5"/>',
        'users' => '<circle cx="9" cy="9" r="3"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0M16 6.2a3 3 0 0 1 0 5.6M17 20a5.5 5.5 0 0 0-2.2-4.4"/>',
        'spark' => '<path d="M12 3.5 13.6 9 19 10.6 13.6 12.2 12 17.7 10.4 12.2 5 10.6 10.4 9 12 3.5Z"/>',
        'chevron-down' => '<path d="m6 9.5 6 6 6-6"/>',
        'mail' => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'map' => '<path d="M9 4 3.5 6.5v13L9 17l6 2.5 5.5-2.5v-13L15 6.5 9 4Z"/><path d="M9 4v13M15 6.5v13"/>',
        'calendar' => '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M4 9.5h16M9 3.5v3M15 3.5v3"/>',
        'lock' => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8.5 10.5V8a3.5 3.5 0 0 1 7 0v2.5"/>',
        'warning' => '<path d="M12 4.5 21 19.5H3L12 4.5Z"/><path d="M12 10v4M12 17h.01"/>',
        'info' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5M12 8h.01"/>',
        'x' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'star' => '<path d="m12 4 2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.6-4.8 2.6.9-5.4L4.2 9.7l5.4-.8L12 4Z"/>',
        'briefcase' => '<rect x="3.5" y="7.5" width="17" height="12" rx="2"/><path d="M9 7.5V6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1.5M3.5 12.5h17"/>',
        'graduation' => '<path d="M3 9.5 12 6l9 3.5-9 3.5L3 9.5Z"/><path d="M7 11.4V16c0 1 2.2 2 5 2s5-1 5-2v-4.6"/>',
        'home' => '<path d="M4 11 12 4l8 7v9h-5v-5h-6v5H4v-9Z"/>',
        'building' => '<rect x="5" y="4" width="9" height="16" rx="1"/><path d="M14 9h5v11h-5M8 8h3M8 12h3M8 16h3M17 12h.01M17 16h.01"/>',
        'route' => '<circle cx="6" cy="18" r="2.5"/><circle cx="18" cy="6" r="2.5"/><path d="M8 16.5C11 15 9 9 16 7.5"/>',
        'target' => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r=".8"/>',
        'eye' => '<path d="M2.5 12S6 6.5 12 6.5 21.5 12 21.5 12 18 17.5 12 17.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.6"/>',
        'refresh' => '<path d="M20 11a8 8 0 1 0-2.3 5.7"/><path d="M20 5.5V11h-5.5"/>',
        'chat' => '<path d="M4 5.5h16v11H10l-4.5 3.5v-3.5H4v-11Z"/><path d="M8 9.5h8M8 12.8h5"/>',
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
        'logout' => '<path d="M14 4H5v16h9M10 12h10M16.5 8.5 20 12l-3.5 3.5"/>',
        'question' => '<circle cx="12" cy="12" r="8.5"/><path d="M9.6 9.6a2.4 2.4 0 1 1 3.4 2.2c-.7.4-1 .8-1 1.7M12 16.5h.01"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9M10 5H4v15h15v-6"/>',
        'sidebar' => '<rect x="3.5" y="4.5" width="17" height="15" rx="2.5"/><path d="M9.5 4.5v15"/>',
        'print' => '<path d="M7 9V4h10v5M7 17H4.5V9h15v8H17"/><path d="M7 14h10v6H7z"/>',
        'send' => '<path d="M4 11.5 20 4l-6.5 16-2.2-6.3L4 11.5Z"/>',
    ];
    $body = $paths[$name] ?? $paths['globe'];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true" focusable="false">
    {!! $body !!}
</svg>
