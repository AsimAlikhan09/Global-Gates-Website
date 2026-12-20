@props(['title', 'lead' => null, 'scene' => 'default', 'crumbs' => [], 'overlap' => false])
{{-- Navy page opener with a destination gate standing on its lower edge. --}}
<section class="gg-cover relative isolate overflow-hidden text-white">
    @if ($scene !== 'default')
        <div class="hero-photos" aria-hidden="true"><x-site.photo :scene="$scene" class="is-on" /></div>
    @endif
    <div class="gg-container grid gap-x-10 sm:grid-cols-[1fr_15rem] lg:grid-cols-[1fr_19rem]">
        <div class="flex flex-col justify-center py-10 sm:py-14 lg:min-h-[21rem] {{ $overlap ? 'pb-40 sm:pb-40' : '' }}">
            @if ($crumbs)
                <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-x-2 text-sm text-slate-300">
                    <a href="{{ route('home') }}" class="inline-flex min-h-[32px] items-center hover:text-white">{{ __('ui.nav_home') }}</a>
                    @foreach ($crumbs as $label => $url)
                        <span aria-hidden="true">/</span>
                        <a href="{{ $url }}" class="inline-flex min-h-[32px] items-center hover:text-white">{{ $label }}</a>
                    @endforeach
                </nav>
            @endif
            <h1 class="anim-fade-up max-w-2xl text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl lg:leading-[1.1]">{{ $title }}</h1>
            @if ($lead)
                <p class="anim-fade-up mt-4 max-w-xl text-body-lg text-slate-200" style="animation-delay:70ms">{{ $lead }}</p>
            @endif
            {{ $slot }}
        </div>
        <div class="hidden items-end {{ $overlap ? '' : 'sm:flex' }}" aria-hidden="true">
            <x-site.gate :scene="$scene" eager class="gate-rise h-[88%] w-full" />
        </div>
    </div>
</section>
