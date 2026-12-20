@props(['light' => false])
<a href="{{ route('home') }}" {{ $attributes->class(['flex items-center gap-2.5']) }}>
    <x-site.mark class="h-auto w-[3.25rem] shrink-0 {{ $light ? 'text-white' : 'text-navy' }}" />
    <span class="font-display text-base font-extrabold leading-[1.15] tracking-tight {{ $light ? 'text-white' : 'text-navy' }}" dir="ltr">
        {{ \Illuminate\Support\Str::replaceLast(' Consultant', '', $site['company_name']) }}
        <span class="block text-xs font-semibold tracking-normal {{ $light ? 'text-slate-300' : 'text-muted' }}">Consultant</span>
    </span>
</a>
