<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ur' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
<body class="bg-marble font-body text-ink antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-navy font-display text-sm font-extrabold text-white">GG</span>
                <span class="font-display text-lg font-extrabold tracking-tight text-navy">Global Gates</span>
            </a>
            <div class="hidden items-center gap-6 text-sm font-medium text-muted md:flex">
                <a href="{{ route('home') }}" class="hover:text-navy">{{ __('ui.nav_home') }}</a>
                <a href="{{ route('about') }}" class="hover:text-navy">{{ __('ui.nav_about') }}</a>
                <a href="{{ route('services') }}" class="hover:text-navy">{{ __('ui.nav_services') }}</a>
                <a href="{{ route('stories.index') }}" class="hover:text-navy">{{ __('ui.nav_stories') }}</a>
                <a href="{{ route('blog.index') }}" class="hover:text-navy">{{ __('ui.nav_blog') }}</a>
                <a href="{{ route('booking.create') }}" class="hover:text-navy">{{ __('ui.nav_book') }}</a>
                <a href="{{ route('tracker.index') }}" class="hover:text-navy">{{ __('ui.nav_tracker') }}</a>
                <a href="{{ route('contact.create') }}" class="hover:text-navy">{{ __('ui.nav_contact') }}</a>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('lang.switch', app()->getLocale() === 'ur' ? 'en' : 'ur') }}"
                   class="rounded-full border border-slate-300 px-4 py-2 text-xs font-semibold text-navy transition hover:bg-slate-100">
                    {{ __('ui.lang_toggle') }}
                </a>
                <a href="{{ route('home') }}#countries" class="rounded-full bg-royal px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-navy">
                    {{ __('ui.cta_check') }}
                </a>
            </div>
        </nav>
    </header>

    <main>@yield('content')</main>

    <footer class="mt-24 border-t border-slate-200 bg-navy text-slate-300">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <p class="font-display text-2xl font-extrabold text-white">{{ $site['company_name'] }}</p>
            <p class="mt-2 text-sm text-slate-400">{{ __('ui.footer_tagline') }}</p>
            <p class="mt-4 text-xs text-slate-400">
                Licence: {{ $site['license_number'] }} &nbsp;•&nbsp; {{ $site['phone'] }} &nbsp;•&nbsp; {{ $site['email'] }}
            </p>
            <p class="mt-6 max-w-3xl text-xs leading-relaxed text-slate-400">
                Disclaimer: Global Gates is a consultancy. Visa decisions are made solely by the immigration authorities.
                No outcome is guaranteed.
            </p>
        </div>
    </footer>

    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener"
       class="fixed bottom-5 right-5 z-50 rounded-full bg-green-500 px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-green-600">
        WhatsApp
    </a>

    <script>
        (function () {
            var reveals = document.querySelectorAll('.reveal');
            if (!reveals.length) return;
            if (!('IntersectionObserver' in window)) {
                reveals.forEach(function (el) { el.classList.add('is-visible'); });
                return;
            }
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            reveals.forEach(function (el) { observer.observe(el); });
        })();
    </script>
</body>
</html>
