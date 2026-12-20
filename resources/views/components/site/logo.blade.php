@props(['light' => false])
<a href="{{ route('home') }}" {{ $attributes->class(['flex items-center gap-2.5']) }}>
    <svg viewBox="0 0 40 44" class="h-10 w-9 shrink-0" aria-hidden="true">
        <path d="M2 43V20a18 18 0 0 1 36 0v23z" fill="{{ $light ? '#fff' : '#0B1F4B' }}"/>
        <path d="M7 43V20.5a13 13 0 0 1 26 0V43" fill="none" stroke="#C9A227" stroke-width="2"/>
        <text x="20" y="30" text-anchor="middle" font-family="'Plus Jakarta Sans',sans-serif" font-weight="800" font-size="13" fill="{{ $light ? '#0B1F4B' : '#fff' }}">GG</text>
    </svg>
    <span class="font-display text-base font-extrabold leading-[1.15] tracking-tight {{ $light ? 'text-white' : 'text-navy' }}" dir="ltr">
        {{ \Illuminate\Support\Str::replaceLast(' Consultant', '', $site['company_name']) }}
        <span class="block text-xs font-semibold tracking-normal {{ $light ? 'text-slate-300' : 'text-muted' }}">Consultant</span>
    </span>
</a>
