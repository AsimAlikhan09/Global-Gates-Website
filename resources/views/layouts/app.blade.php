<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ur' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @php
        $pageTitle = trim($__env->yieldContent('title')) ?: 'Visa, Study & Immigration Consultants';
        $pageDescription = trim($__env->yieldContent('meta_description'))
            ?: 'Know before you apply. Check your visa eligibility in 3 minutes, free — New Zealand, Ireland, Australia and the USA.';
    @endphp

    <title>{{ $pageTitle }} — Global Gates Consultant</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ trim($__env->yieldContent('canonical')) ?: url()->current() }}">
    <meta name="robots" content="@yield('robots', 'index,follow')">

    <meta property="og:site_name" content="Global Gates Consultant">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle }} — Global Gates Consultant">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ app()->getLocale() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }} — Global Gates Consultant">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="theme-color" content="#0B1F4B">

    @stack('meta')

    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Global Gates Consultant',
            'url' => url('/'),
            'description' => 'Eligibility-first visa, study and immigration consultancy with honest verdicts.',
            'areaServed' => 'PK',
            'knowsAbout' => ['Study Visa', 'Work Visa', 'Immigration', 'Citizenship'],
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>

    <link rel="stylesheet" href="{{ asset('build/app.css') }}">
</head>
<body class="flex min-h-screen flex-col bg-marble font-body text-ink antialiased">
    <a href="#main"
       class="sr-only focus:not-sr-only focus:absolute focus:start-3 focus:top-3 focus:z-50 focus:rounded-full focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        {{ __('ui.skip_to_content') }}
    </a>

    <div class="h-1 w-full shrink-0" style="background-image: var(--gg-brass)" aria-hidden="true"></div>

    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-line/70 bg-white/85 backdrop-blur">
        <nav class="gg-container flex items-center justify-between gap-3 py-3" aria-label="Main">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="relative grid h-10 w-10 place-items-center rounded-xl bg-navy font-display text-sm font-extrabold text-white ring-2 ring-gold/70">
                    <span class="tracking-tight">GG</span>
                </span>
                <span class="flex flex-col leading-none">
                    <span class="font-display text-base font-extrabold tracking-tight text-navy">{{ $site['company_name'] }}</span>
                    <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-gold">Consultant</span>
                </span>
            </a>

            <div class="hidden items-center gap-7 text-sm font-medium text-muted lg:flex">
                <a href="{{ route('home') }}#countries" class="transition hover:text-navy">{{ __('ui.nav_countries') }}</a>
                <a href="{{ route('services') }}" class="transition hover:text-navy">{{ __('ui.nav_services') }}</a>
                <a href="{{ route('stories.index') }}" class="transition hover:text-navy">{{ __('ui.nav_stories') }}</a>
                <a href="{{ route('tracker.index') }}" class="transition hover:text-navy">{{ __('ui.nav_tracker') }}</a>
                <a href="{{ route('blog.index') }}" class="transition hover:text-navy">{{ __('ui.nav_blog') }}</a>
                <a href="{{ route('about') }}" class="transition hover:text-navy">{{ __('ui.nav_about') }}</a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('lang.switch', app()->getLocale() === 'ur' ? 'en' : 'ur') }}"
                   hreflang="{{ app()->getLocale() === 'ur' ? 'en' : 'ur' }}"
                   class="hidden min-h-[44px] items-center rounded-full border border-line px-4 text-xs font-semibold text-navy transition hover:bg-ice sm:inline-flex">
                    {{ __('ui.lang_toggle') }}
                </a>
                <a href="{{ route('home') }}#countries" class="btn-primary btn-sm hidden sm:inline-flex">
                    <x-icon name="stamp" class="h-4 w-4" />
                    {{ __('ui.cta_check') }}
                </a>
                <button type="button" @click="open = ! open" :aria-expanded="open.toString()"
                        class="icon-btn lg:hidden" aria-label="{{ __('ui.menu') }}">
                    <x-icon name="menu" class="h-5 w-5" x-show="! open" />
                    <x-icon name="x" class="h-5 w-5" x-show="open" x-cloak />
                </button>
            </div>
        </nav>

        {{-- Mobile menu --}}
        <div x-show="open" x-cloak x-transition.opacity.duration.200ms @click.outside="open = false"
             class="border-t border-line bg-white lg:hidden">
            <div class="gg-container grid gap-1 py-3 text-sm font-medium text-muted">
                <a href="{{ route('home') }}#countries" class="rounded-lg px-3 py-3 transition hover:bg-ice hover:text-navy">{{ __('ui.nav_countries') }}</a>
                <a href="{{ route('services') }}" class="rounded-lg px-3 py-3 transition hover:bg-ice hover:text-navy">{{ __('ui.nav_services') }}</a>
                <a href="{{ route('stories.index') }}" class="rounded-lg px-3 py-3 transition hover:bg-ice hover:text-navy">{{ __('ui.nav_stories') }}</a>
                <a href="{{ route('tracker.index') }}" class="rounded-lg px-3 py-3 transition hover:bg-ice hover:text-navy">{{ __('ui.nav_tracker') }}</a>
                <a href="{{ route('blog.index') }}" class="rounded-lg px-3 py-3 transition hover:bg-ice hover:text-navy">{{ __('ui.nav_blog') }}</a>
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-3 transition hover:bg-ice hover:text-navy">{{ __('ui.nav_about') }}</a>
                <a href="{{ route('booking.create') }}" class="rounded-lg px-3 py-3 transition hover:bg-ice hover:text-navy">{{ __('ui.nav_book') }}</a>
                <a href="{{ route('contact.create') }}" class="rounded-lg px-3 py-3 transition hover:bg-ice hover:text-navy">{{ __('ui.nav_contact') }}</a>
                <div class="mt-2 flex items-center gap-2 px-3 pb-1">
                    <a href="{{ route('lang.switch', app()->getLocale() === 'ur' ? 'en' : 'ur') }}"
                       class="btn-outline btn-sm flex-1">{{ __('ui.lang_toggle') }}</a>
                    <a href="{{ route('home') }}#countries" class="btn-primary btn-sm flex-1">{{ __('ui.cta_check') }}</a>
                </div>
            </div>
        </div>
    </header>

    <main id="main" class="flex-1 pb-24 lg:pb-0">
        @yield('content')
    </main>

    <footer class="gg-cover mt-20 text-slate-300">
        <div class="gg-container grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-white font-display text-sm font-extrabold text-navy ring-2 ring-gold/70">GG</span>
                    <span class="font-display text-lg font-extrabold text-white">{{ $site['company_name'] }}</span>
                </div>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-slate-400">{{ __('ui.footer_tagline') }}</p>
                <div class="mt-5 space-y-2 text-sm">
                    <a href="tel:{{ $site['phone'] }}" class="flex items-center gap-2 text-slate-300 transition hover:text-white">
                        <x-icon name="phone" class="h-4 w-4 text-gold" /> {{ $site['phone'] }}
                    </a>
                    <a href="mailto:{{ $site['email'] }}" class="flex items-center gap-2 text-slate-300 transition hover:text-white">
                        <x-icon name="mail" class="h-4 w-4 text-gold" /> {{ $site['email'] }}
                    </a>
                </div>
            </div>

            <div>
                <p class="text-eyebrow uppercase text-gold-soft">{{ __('ui.nav_countries') }}</p>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}#countries" class="transition hover:text-white">{{ __('ui.nav_countries') }}</a></li>
                    <li><a href="{{ route('services') }}" class="transition hover:text-white">{{ __('ui.nav_services') }}</a></li>
                    <li><a href="{{ route('stories.index') }}" class="transition hover:text-white">{{ __('ui.nav_stories') }}</a></li>
                    <li><a href="{{ route('blog.index') }}" class="transition hover:text-white">{{ __('ui.nav_blog') }}</a></li>
                </ul>
            </div>

            <div>
                <p class="text-eyebrow uppercase text-gold-soft">{{ __('ui.nav_contact') }}</p>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="transition hover:text-white">{{ __('ui.nav_about') }}</a></li>
                    <li><a href="{{ route('tracker.index') }}" class="transition hover:text-white">{{ __('ui.nav_tracker') }}</a></li>
                    <li><a href="{{ route('booking.create') }}" class="transition hover:text-white">{{ __('ui.nav_book') }}</a></li>
                    <li><a href="{{ route('contact.create') }}" class="transition hover:text-white">{{ __('ui.nav_contact') }}</a></li>
                </ul>
            </div>

            <div>
                <p class="text-eyebrow uppercase text-gold-soft">{{ __('ui.trust_license') }}</p>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-slate-400">Licence</dt>
                        <dd class="mt-0.5 font-semibold text-white">{{ $site['license_number'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400">{{ __('ui.contact_office') }}</dt>
                        <dd class="mt-0.5 text-slate-300">{{ $site['address'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="gg-container flex flex-col gap-4 py-6 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <p class="max-w-2xl leading-relaxed">{{ __('ui.footer_disclaimer') }}</p>
                <p class="shrink-0">&copy; {{ date('Y') }} {{ $site['company_name'] }}</p>
            </div>
        </div>
    </footer>

    {{-- Mobile bottom CTA bar --}}
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white/95 px-3 pt-2 backdrop-blur lg:hidden"
         style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom))">
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}#countries" class="btn-primary flex-1" data-gg="cta_bar">
                <x-icon name="stamp" class="h-4 w-4" />
                {{ __('ui.cta_check') }}
            </a>
            <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
               data-gg-whatsapp="cta_bar" aria-label="{{ __('ui.cta_whatsapp') }}"
               class="btn-whatsapp w-14 shrink-0 px-0">
                <x-icon name="whatsapp" class="h-5 w-5" />
            </a>
        </div>
    </div>

    {{-- Desktop floating WhatsApp --}}
    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
       data-gg-whatsapp="floating" aria-label="{{ __('ui.cta_whatsapp') }}"
       class="fixed bottom-6 end-6 z-40 hidden h-14 w-14 place-items-center rounded-full bg-emerald-600 text-white shadow-e3 transition hover:brightness-95 lg:grid">
        <x-icon name="whatsapp" class="h-6 w-6" />
    </a>

    <x-ui.toast />

    <x-chat.widget />

    <script src="{{ asset('vendor/alpine.min.js') }}" defer></script>
    <script src="{{ asset('build/site.js') }}" defer></script>
    @if (config('chat.enabled'))
        <script src="{{ asset('build/chat.js') }}" defer></script>
    @endif
    @stack('scripts')
</body>
</html>
