@props(['scene' => 'nz', 'href' => null, 'location' => 'closing_call'])
<section class="gg-container pb-16 sm:pb-24">
    <div class="gg-cover relative isolate grid overflow-hidden rounded-2xl text-white md:grid-cols-[1fr_16rem] lg:grid-cols-[1fr_20rem]">
        <div class="hero-photos" aria-hidden="true"><x-site.photo :scene="$scene" lazy class="is-on" /></div>
        <div class="p-7 sm:p-12">
            <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ __('site.call_title') }}</h2>
            <p class="mt-4 max-w-lg text-body-lg text-slate-200">{{ __('site.call_text') }}</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ $href ?? route('home').'#check' }}" class="btn-gold">{{ __('site.start_check') }}</a>
                <a href="{{ route('booking.create') }}" class="btn-ghost-light">{{ __('ui.cta_book') }}</a>
                <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" data-gg-whatsapp="{{ $location }}" class="btn-ghost-light">
                    <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
                </a>
            </div>
        </div>
        <div class="hidden items-end justify-center pt-8 md:flex" aria-hidden="true">
            <x-site.gate :scene="$scene" class="h-full w-52" />
        </div>
    </div>
</section>
