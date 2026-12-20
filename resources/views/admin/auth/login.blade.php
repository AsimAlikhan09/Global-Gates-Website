<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in — Global Gates Admin</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/mark.svg') }}?v=2">
    <link rel="stylesheet" href="{{ asset('build/app.css') }}?v={{ filemtime(public_path('build/app.css')) }}">
    <script src="{{ asset('vendor/alpine.min.js') }}" defer></script>
</head>
<body class="admin min-h-full">
<main class="grid min-h-screen grid-rows-[auto_1fr] lg:grid-cols-[1.15fr_1fr] lg:grid-rows-1">
    {{-- Passport cover --}}
    <section class="relative isolate flex flex-col overflow-hidden bg-navy px-6 py-7 text-white lg:px-14 lg:py-12">
        <div class="hero-photos" aria-hidden="true"><x-site.photo scene="pk" class="is-on" /></div>
        <div class="flex items-center gap-3">
            <span class="admin-crest !w-14"><x-site.mark class="w-full" /></span>
            <span class="font-display text-lg font-extrabold">Global Gates Consultant</span>
        </div>
        <div class="my-auto hidden w-full py-10 lg:block" aria-hidden="true">
            <div class="relative w-full" style="aspect-ratio: 1240 / 448">
                <img src="{{ asset('images/world-dots.svg') }}" alt="" class="absolute inset-0 h-full w-full">
                <svg viewBox="0 0 1240 448" class="absolute inset-0 h-full w-full overflow-visible" fill="none" stroke="#E3C567" stroke-width="4" stroke-linecap="round">
                    <path pathLength="1" class="route-path is-drawn" d="M800 124Q464 -80 128 92"/>
                    <path pathLength="1" class="route-path is-drawn" d="M800 124Q646 -10 492 36"/>
                    <path pathLength="1" class="route-path is-drawn" d="M800 124Q928 140 1056 348"/>
                    <path pathLength="1" class="route-path is-drawn" d="M800 124Q1040 100 1212 408"/>
                </svg>
                @foreach ([[800, 124], [128, 92], [492, 36], [1056, 348], [1212, 408]] as [$x, $y])
                    <span class="map-pin {{ $loop->first ? 'bg-white' : 'bg-gold-soft' }}" style="left: {{ $x / 12.4 }}%; top: {{ $y / 4.48 }}%"></span>
                @endforeach
            </div>
        </div>
        <div class="mt-6 max-w-lg lg:mt-0">
            <p class="font-display text-2xl font-extrabold leading-tight lg:text-4xl">Every client’s journey starts at this desk.</p>
            <p class="mt-3 hidden text-slate-300 lg:block">Leads, consultations, cases and live chat for the Global Gates team.</p>
        </div>
    </section>

    {{-- Passport data page --}}
    <section class="gg-marble flex min-w-0 flex-col">
        <div class="m-auto w-full max-w-md px-6 py-10">
            <h1 class="font-display text-3xl font-extrabold text-navy">Sign in</h1>
            <p class="mt-2 text-muted">Use your staff account.</p>

            @if ($errors->any())
                <div role="alert" class="mt-6 flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    <x-icon name="warning" class="mt-0.5 h-4 w-4 shrink-0" />{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5" x-data="{ show: false, busy: false }" @submit="busy = true" @pageshow.window="busy = false">
                @csrf
                <div>
                    <label for="email" class="field-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field-input">
                </div>
                <div>
                    <label for="password" class="field-label">Password</label>
                    <div class="relative">
                        <input id="password" type="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" class="field-input pr-14">
                        <button type="button" @click="show = ! show" :aria-pressed="show.toString()" aria-label="Show password" :class="show ? 'text-royal' : 'text-muted'" class="absolute inset-y-0 right-1 grid w-11 place-items-center"><x-icon name="eye" /></button>
                    </div>
                </div>
                <label class="flex min-h-[44px] items-center gap-3 text-sm text-ink">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-royal">
                    Keep me signed in on this computer
                </label>
                <button class="btn-primary w-full !rounded-lg" :disabled="busy"><span x-text="busy ? 'Signing in…' : 'Sign in'">Sign in</span></button>
            </form>
            <a href="{{ route('home') }}" class="mt-6 inline-flex min-h-[44px] items-center gap-2 text-sm font-medium text-muted hover:text-navy"><x-icon name="arrow-left" class="h-4 w-4" />Back to website</a>
        </div>
        <div aria-hidden="true" class="mrz">P&lt;GGC&lt;STAFF&lt;&lt;GLOBAL&lt;GATES&lt;CONSULTANT&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;<br>NZ&lt;&lt;IE&lt;&lt;AU&lt;&lt;US&lt;&lt;{{ date('Y') }}&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;</div>
    </section>
</main>
</body>
</html>
