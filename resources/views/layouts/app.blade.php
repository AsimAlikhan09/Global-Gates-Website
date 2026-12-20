<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ur' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @php
        $isUrdu = app()->getLocale() === 'ur';
        $pageTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES) ?: __('site.home_meta_title');
        $pageDescription = html_entity_decode(trim($__env->yieldContent('meta_description')), ENT_QUOTES) ?: __('site.home_meta');
        $shareImage = trim($__env->yieldContent('og_image')) ?: asset('images/logo-share.jpg');
        $path = request()->getPathInfo() === '/' ? '' : request()->getPathInfo();
        $siteRoot = request()->attributes->get('site_root', url('/'));
    @endphp

    <title>{{ $pageTitle }} — Global Gates Consultant</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ trim($__env->yieldContent('canonical')) ?: url()->current() }}">
    <meta name="robots" content="@yield('robots', 'index,follow,max-image-preview:large')">
    @if (! Str::contains($__env->yieldContent('robots'), 'noindex'))
        <link rel="alternate" hreflang="en" href="{{ $siteRoot.($path ?: '/') }}">
        <link rel="alternate" hreflang="ur" href="{{ $siteRoot.'/ur'.$path }}">
        <link rel="alternate" hreflang="x-default" href="{{ $siteRoot.($path ?: '/') }}">
    @endif

    <meta property="og:site_name" content="Global Gates Consultant">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle }} — Global Gates Consultant">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ $isUrdu ? 'ur_PK' : 'en_GB' }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta name="twitter:image" content="{{ $shareImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }} — Global Gates Consultant">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="theme-color" content="#0B1F4B">

    @stack('meta')

    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'Global Gates Consultant',
            'url' => $siteRoot,
            'logo' => asset('images/logo-share.jpg'),
            'description' => 'Eligibility-first visa, study and immigration consultancy with honest verdicts.',
            'telephone' => $site['phone'],
            'email' => $site['email'],
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => $site['address'], 'addressCountry' => 'PK'],
            'areaServed' => 'PK',
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/mark.svg') }}?v=2">
    <link rel="preload" href="{{ asset('build/fonts/inter-56724408.woff2') }}" as="font" type="font/woff2" crossorigin>
    @if (app()->getLocale() === 'ur')
        <link rel="preload" href="{{ asset('build/fonts/noto-nastaliq-urdu-c1303a4a.woff2') }}" as="font" type="font/woff2" crossorigin>
    @else
        <link rel="preload" href="{{ asset('build/fonts/plus-jakarta-sans-fdb05bf0.woff2') }}" as="font" type="font/woff2" crossorigin>
    @endif
    <link rel="stylesheet" href="{{ versioned('build/app.css') }}">
    <script>
        (function (root) {
            root.classList.add('js');
            // The opening gate plays on the first page of a visit only.
            try {
                @if ($film = is_file(public_path('images/gate/wide.mp4')) && is_file(public_path('images/gate/tall.mp4')))
                if (! sessionStorage.gg_entered && ! matchMedia('(prefers-reduced-motion: reduce)').matches) root.classList.add('gate-in');
                sessionStorage.gg_entered = 1;
                @endif
            } catch (e) {}
            // Ends the opening; the page waits for `gg:entered` before it moves or loads anything of its own.
            window.ggEnter = function () {
                if (! root.classList.contains('gate-in')) return;
                root.classList.remove('gate-in');
                dispatchEvent(new Event('gg:entered'));
            };
            ['keydown', 'wheel', 'touchmove'].forEach(function (type) { addEventListener(type, window.ggEnter, { once: true, passive: true }); });
        })(document.documentElement);
    </script>
</head>
<body class="flex min-h-screen flex-col bg-marble font-body text-ink antialiased">
    @includeWhen($film, 'components.site.entry')
    <a href="#main"
       class="sr-only focus:not-sr-only focus:absolute focus:start-3 focus:top-3 focus:z-50 focus:rounded-full focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        {{ __('ui.skip_to_content') }}
    </a>

    @php
        $otherLanguage = $siteRoot.($isUrdu ? ($path ?: '/') : '/ur'.$path).(request()->getQueryString() ? '?'.request()->getQueryString() : '');
        $navLinks = [
            ['services', __('ui.nav_services'), 'services*'],
            ['stories.index', __('ui.nav_stories'), 'stories.*'],
            ['tracker.index', __('ui.nav_tracker'), 'tracker.*'],
            ['blog.index', __('ui.nav_blog'), 'blog.*'],
            ['about', __('ui.nav_about'), 'about'],
        ];
    @endphp

    <header x-data="{ open: false, places: false, glass: window.scrollY > 12 }" @keydown.escape="open = places = false"
            @scroll.window.passive="glass = window.scrollY > 12" :class="glass && 'is-glass'"
            class="site-header sticky top-0 z-40">
        <nav class="gg-container flex h-[4.5rem] items-center justify-between gap-3" aria-label="Main">
            <x-site.logo />

            <div class="hidden items-center gap-1 text-sm font-medium text-muted lg:flex">
                <div class="relative" @mouseenter="places = true" @mouseleave="places = false" @focusout="if (! $el.contains($event.relatedTarget)) places = false">
                    <button type="button" @click="places = ! places" :aria-expanded="places.toString()" aria-controls="places-menu"
                            class="top-link" @if (request()->routeIs('countries.*', 'programs.*', 'eligibility.*')) data-active @endif>
                        {{ __('ui.nav_countries') }}
                        <span class="transition duration-200" :class="places && 'rotate-180'"><x-icon name="chevron-down" class="h-4 w-4" /></span>
                    </button>
                    <div id="places-menu" x-show="places" x-cloak x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="-translate-y-1 opacity-0"
                         class="absolute start-0 top-full w-[35rem] pt-2">
                        <div class="rounded-2xl border border-line bg-white p-5 shadow-e3">
                            <div class="grid grid-cols-4 gap-4">
                                @foreach ($destinations as $place)
                                    <a href="{{ route('countries.show', $place->slug) }}" class="group text-center font-semibold text-navy hover:text-royal">
                                        <x-site.gate :scene="$place->flag" class="h-32 w-full transition duration-200 group-hover:-translate-y-1" />
                                        <span class="mt-2 block">{{ trans('site.places')[$place->flag] ?? $place->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                            <a href="{{ route('home') }}#countries" @click="places = false" class="link mt-2">{{ __('site.all_programmes') }}<x-icon name="arrow-right" class="h-4 w-4 rtl-flip" /></a>
                        </div>
                    </div>
                </div>
                @foreach ($navLinks as [$routeName, $label, $pattern])
                    <a href="{{ route($routeName) }}" class="top-link" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ $otherLanguage }}" hreflang="{{ $isUrdu ? 'en' : 'ur' }}" lang="{{ $isUrdu ? 'en' : 'ur' }}"
                   class="hidden min-h-[44px] items-center rounded-full px-3 text-sm font-semibold text-navy transition hover:bg-ice sm:inline-flex lang-toggle">{{ __('ui.lang_toggle') }}</a>
                <a href="{{ route('home') }}#check" class="btn-primary !hidden px-5 sm:!inline-flex">{{ __('ui.cta_check') }}</a>
                <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="mobile-menu"
                        class="icon-btn lg:hidden" aria-label="{{ __('ui.menu') }}">
                    <x-icon name="menu" class="h-5 w-5" x-show="! open" />
                    <x-icon name="x" class="h-5 w-5" x-show="open" x-cloak />
                </button>
            </div>
        </nav>

        <div id="mobile-menu" x-show="open" x-cloak x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="-translate-y-2 opacity-0" @click.outside="open = false"
             class="absolute inset-x-0 top-full max-h-[calc(100dvh-4.5rem)] overflow-y-auto border-b border-line bg-white shadow-e3 lg:hidden">
            <div class="gg-container pb-28 pt-5">
                <div class="grid grid-cols-4 gap-3">
                    @foreach ($destinations as $place)
                        <a href="{{ route('countries.show', $place->slug) }}" class="text-center text-xs font-semibold leading-snug text-navy">
                            <x-site.gate :scene="$place->flag" class="mb-1.5 h-24 w-full" />{{ trans('site.places')[$place->flag] ?? $place->name }}
                        </a>
                    @endforeach
                </div>
                <div class="mt-4 divide-y divide-line border-t border-line font-medium text-navy">
                    @foreach ([...$navLinks, ['booking.create', __('ui.nav_book'), 'booking.*'], ['contact.create', __('ui.nav_contact'), 'contact.*']] as [$routeName, $label, $pattern])
                        <a href="{{ route($routeName) }}" class="flex min-h-[48px] items-center justify-between" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                            {{ $label }}<x-icon name="arrow-right" class="h-4 w-4 text-slate-400 rtl-flip" />
                        </a>
                    @endforeach
                </div>
                <a href="{{ $otherLanguage }}" lang="{{ $isUrdu ? 'en' : 'ur' }}" class="lang-toggle btn-outline mt-4 w-full">{{ __('ui.lang_toggle') }}</a>
            </div>
        </div>
    </header>

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-navy pb-24 text-slate-300 lg:pb-0">
        <div class="gg-container grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1.3fr]">
            <div>
                <x-site.logo light class="w-fit" />
                <p class="mt-5 max-w-xs text-sm leading-relaxed">{{ __('ui.trust_why_no_3') }}</p>
                <div class="mt-4 flex flex-col items-start text-sm">
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $site['phone']) }}" class="foot-link"><x-icon name="phone" class="h-4 w-4 text-gold-soft" /><span dir="ltr">{{ $site['phone'] }}</span></a>
                    <a href="mailto:{{ $site['email'] }}" class="foot-link"><x-icon name="mail" class="h-4 w-4 text-gold-soft" /><span dir="ltr">{{ $site['email'] }}</span></a>
                </div>
            </div>
            <div>
                <p class="font-display font-bold text-white">{{ __('ui.nav_countries') }}</p>
                <ul class="mt-3 text-sm">
                    @foreach ($destinations as $place)
                        <li><a href="{{ route('countries.show', $place->slug) }}" class="foot-link">{{ trans('site.places')[$place->flag] ?? $place->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="font-display font-bold text-white">{{ __('site.explore') }}</p>
                <ul class="mt-3 text-sm">
                    @foreach ([...$navLinks, ['booking.create', __('ui.nav_book')], ['contact.create', __('ui.nav_contact')]] as $link)
                        <li><a href="{{ route($link[0]) }}" class="foot-link">{{ $link[1] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <dl class="space-y-5 text-sm">
                <div>
                    <dt class="font-display text-base font-bold text-white">{{ __('ui.trust_license') }}</dt>
                    <dd class="mt-2 break-words">{{ $site['license_number'] }}</dd>
                </div>
                <div>
                    <dt class="font-display text-base font-bold text-white">{{ __('ui.contact_office') }}</dt>
                    <dd class="mt-2">{{ $site['address'] }}</dd>
                </div>
            </dl>
        </div>

        <div class="border-t border-white/15">
            <div class="gg-container flex flex-col gap-4 py-6 text-sm lg:flex-row lg:items-center lg:justify-between lg:pe-28">
                <p class="max-w-xl leading-relaxed">{{ __('ui.footer_disclaimer') }}</p>
                <div class="flex flex-wrap items-center gap-x-5">
                    <a href="{{ route('legal.privacy') }}" class="foot-link">{{ __('site.privacy') }}</a>
                    <a href="{{ route('legal.terms') }}" class="foot-link">{{ __('site.terms') }}</a>
                    <a href="{{ route('legal.disclaimer') }}" class="foot-link">{{ __('site.disclaimer') }}</a>
                    <span>&copy; {{ date('Y') }} {{ $site['company_name'] }}</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Mobile bottom CTA bar (the eligibility check has its own controls) --}}
    @unless (request()->routeIs('eligibility.create'))
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white/95 px-3 pt-2 backdrop-blur lg:hidden"
         style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom))">
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}#check" class="btn-primary flex-1" data-gg="cta_bar">
                {{ __('ui.cta_check') }}
            </a>
            <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
               data-gg-whatsapp="cta_bar" aria-label="{{ __('ui.cta_whatsapp') }}"
               class="btn-whatsapp w-14 shrink-0 px-0">
                <x-icon name="whatsapp" class="h-5 w-5" />
            </a>
        </div>
    </div>

    @endunless

    {{-- Desktop floating WhatsApp --}}
    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
       data-gg-whatsapp="floating" aria-label="{{ __('ui.cta_whatsapp') }}"
       class="fixed bottom-6 end-6 z-40 hidden h-14 w-14 place-items-center rounded-full bg-emerald-600 text-white shadow-e3 transition hover:brightness-95 lg:grid">
        <x-icon name="whatsapp" class="h-6 w-6" />
    </a>

    <x-ui.toast />

    <x-chat.widget />

    <script src="{{ versioned('vendor/alpine.min.js') }}" defer></script>
    <script src="{{ versioned('build/site.js') }}" defer></script>
    @if (config('chat.enabled'))
        <script src="{{ versioned('build/chat.js') }}" defer></script>
    @endif
    @stack('scripts')
</body>
</html>
