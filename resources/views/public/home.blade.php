@extends('layouts.app')

@section('meta_description', __('site.home_meta'))

@section('content')
    {{-- ====================== CHECK-IN: PICK A GATE ====================== --}}
    @php $first = $destinations->first(fn ($place) => $place->programs->isNotEmpty()); @endphp
    <section id="check" class="scroll-mt-16"
             x-data="{
                 places: {{ Js::from($destinations) }},
                 names: {{ Js::from(__('site.places')) }},
                 links: {{ Js::from(['check' => route('eligibility.create', ':slug'), 'about' => route('programs.show', ':slug')]) }},
                 gate: {{ (int) $first?->id }},
                 slug: {{ Js::from($first?->programs->first()->slug) }},
                 get place() { return this.places.find(p => p.id === this.gate) },
                 get programme() { return this.place?.programs.find(p => p.slug === this.slug) },
                 choose(id) { this.gate = id; this.slug = this.place.programs[0]?.slug },
                 timer: null,
                 tour() {
                     this.$root.querySelectorAll('[data-src]').forEach(i => { i.srcset = i.dataset.srcset; i.src = i.dataset.src });
                     if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                     const open = this.places.filter(p => p.programs.length);
                     let turn = 0;
                     this.timer = setInterval(() => {
                         if (document.hidden) return;
                         this.choose(open[++turn % open.length].id);
                         if (turn === open.length) this.hold();
                     }, 6000);
                 },
                 hold() { clearInterval(this.timer); this.timer = 0 },
             }"
             @load.window.once="if (timer === null && ! document.documentElement.classList.contains('gate-in')) tour()" @gg:entered.window.once="if (timer === null) tour()" @pointerdown="hold()" @focusin="hold()" @pointermove.once="hold()">
        <div class="relative isolate overflow-hidden bg-navy text-white">
            <div class="hero-photos" aria-hidden="true">
                @foreach ($destinations as $place)
                    @continue($place->programs->isEmpty())
                    <x-site.photo :scene="$place->flag" :later="! $place->is($first)" :class="$place->is($first) ? 'is-on' : ''" ::class="{ 'is-on': gate === {{ $place->id }} }" />
                @endforeach
            </div>
            <div class="gg-container grid items-end gap-8 pt-10 sm:pt-14 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-14">
                <div class="lg:pb-28">
                    <h1 class="anim-fade-up max-w-lg text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl">{{ __('ui.hero_title') }}</h1>
                    <p class="anim-fade-up mt-5 max-w-lg text-lg leading-relaxed text-slate-200" style="animation-delay:80ms">{{ __('site.hero_lead') }}</p>
                    <p class="anim-fade-up mt-6 hidden lg:block" style="animation-delay:160ms">
                        <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" data-gg-whatsapp="hero" class="btn-ghost-light">
                            <x-icon name="whatsapp" class="h-5 w-5" />{{ __('ui.cta_whatsapp') }}
                        </a>
                    </p>
                </div>

                <div class="gates" role="group" aria-label="{{ __('site.choose_gate') }}">
                    @foreach ($destinations as $place)
                        @continue($place->programs->isEmpty())
                        <button type="button" style="--i: {{ $loop->index }}" @click="choose({{ $place->id }})"
                                aria-pressed="{{ $place->is($first) ? 'true' : 'false' }}" :aria-pressed="(gate === {{ $place->id }}).toString()"
                                aria-label="{{ trans('site.places')[$place->flag] ?? $place->name }}">
                            <x-site.gate :scene="$place->flag" eager />
                            <span class="gate-name" aria-hidden="true">
                                <span class="text-base sm:text-2xl" x-show="gate === {{ $place->id }}" @unless ($place->is($first)) x-cloak @endunless>{{ trans('site.places')[$place->flag] ?? $place->name }}</span>
                                <span class="text-sm uppercase sm:text-base" x-show="gate !== {{ $place->id }}" @if ($place->is($first)) x-cloak @endif>{{ $place->flag }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        @if ($first)
            <div class="relative">
                <div class="absolute inset-x-0 top-0 h-1/2 bg-navy" aria-hidden="true"></div>
                <div class="gg-container">
                    <div class="pass">
                        <div class="flex items-center gap-4">
                            <p class="shrink-0"><span class="pass-label">{{ __('site.from') }}</span><span class="font-display text-xl font-extrabold text-navy sm:text-2xl">{{ __('site.places.pk') }}</span></p>
                            <span class="pass-route" aria-hidden="true"><x-icon name="plane" class="h-5 w-5 text-royal rtl-flip" /></span>
                            <p class="min-w-0 text-end" :aria-live="timer ? 'off' : 'polite'"><span class="pass-label">{{ __('site.to') }}</span><span class="font-display text-xl font-extrabold text-navy sm:text-2xl" x-text="names[place.flag] ?? place.name">{{ trans('site.places')[$first->flag] ?? $first->name }}</span></p>
                        </div>
                        <div class="!pt-0 lg:!pt-7">
                            <label for="programme" class="pass-label">{{ __('site.programme') }}</label>
                            <select id="programme" class="select mt-1.5" x-model="slug">
                                <template x-for="p in place.programs" :key="p.slug">
                                    <option :value="p.slug" x-text="p.name" :selected="p.slug === slug"></option>
                                </template>
                            </select>
                            <p class="mt-2 text-sm text-muted" dir="auto" x-text="programme?.summary">{{ $first->programs->first()->summary }}</p>
                        </div>
                        <div class="tear flex flex-col justify-center gap-1 lg:w-64">
                            <a class="btn-gold w-full" data-gg="hero_cta" href="{{ route('eligibility.create', $first->programs->first()->slug) }}" :href="links.check.replace(':slug', slug)">{{ __('site.start_check') }}</a>
                            <a class="link justify-center text-sm" href="{{ route('programs.show', $first->programs->first()->slug) }}" :href="links.about.replace(':slug', slug)">{{ __('site.about_programme') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- ========================= THREE VERDICTS ========================= --}}
    <section class="gg-container py-16 sm:py-24">
        <div class="max-w-2xl">
            <h2 class="text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">{{ __('site.verdict_title') }}</h2>
            <p class="mt-4 text-body-lg text-muted">{{ __('site.verdict_lead') }}</p>
        </div>
        <div class="verdicts mt-10">
            @foreach (['strong', 'possible', 'not_yet'] as $band)
                <div>
                    <x-ui.stamp :band="$band" size="sm" :animate="false" class="shrink-0" />
                    <div>
                        <h3 class="text-h3 text-navy">{{ __('ui.band_'.$band.'_note') }}</h3>
                        <p class="mt-2 leading-relaxed text-muted">{{ __('site.verdict_'.$band) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ======================= PROGRAMME BOARD ======================= --}}
    <section id="countries" class="gg-container scroll-mt-24">
        <div class="overflow-hidden rounded-2xl bg-navy text-white shadow-e3">
            <div class="px-4 py-7 sm:px-6 sm:py-9">
                <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ __('site.board_title') }}</h2>
                <p class="mt-2 text-slate-200">{{ __('site.board_lead') }}</p>
            </div>
            <ul>
                @foreach ($destinations as $place)
                    @foreach ($place->programs as $program)
                        <x-site.programme-row :program="$program" :place="trans('site.places')[$place->flag] ?? $place->name" />
                    @endforeach
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ========================= SERVICES ========================= --}}
    @if ($services->isNotEmpty())
        <section class="gg-container pt-16 sm:pt-24">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
                <h2 class="text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">{{ __('site.services_title') }}</h2>
                <a href="{{ route('services') }}" class="link">{{ __('site.packages_all') }}<x-icon name="arrow-right" class="h-4 w-4 rtl-flip" /></a>
            </div>
            <ul class="service-tiles mt-9">
                @foreach ($services as $service)<x-site.service-tile :service="$service" :index="$loop->index" />@endforeach
            </ul>
        </section>
    @endif

    <x-site.journey />

    {{-- ========================= CASE TRACKER ========================= --}}
    <section class="bg-ice">
        <div class="gg-container grid items-center gap-12 py-16 sm:py-24 lg:grid-cols-2 lg:gap-20">
            <div>
                <h2 class="max-w-lg text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">{{ __('site.track_title') }}</h2>
                <p class="mt-4 max-w-lg text-body-lg text-muted">{{ __('site.track_lead') }}</p>
                <a href="{{ route('tracker.index') }}" class="btn-primary mt-8">{{ __('ui.tracker_title') }}</a>
            </div>
            <div class="reveal rounded-2xl bg-white p-6 shadow-e3 sm:p-8">
                <div class="flex items-center justify-between gap-4 border-b-2 border-dashed border-line pb-5">
                    <p class="font-display text-xl font-extrabold text-navy num" dir="ltr">GG-2026-0147</p>
                    <span class="badge-slate">{{ __('site.track_example') }}</span>
                </div>
                <ol class="stages mt-6">
                    @foreach (__('site.track_stages') as $stage)
                        <li data-state="{{ $loop->index < 2 ? 'done' : ($loop->index === 2 ? 'now' : 'next') }}">
                            <span class="stages-dot">@if ($loop->index < 2)<x-icon name="check" class="h-4 w-4" stroke="3" />@endif</span>
                            <span class="font-semibold">{{ $stage }}</span>
                            @if ($loop->index === 2)<span class="badge-ice ms-auto">{{ __('site.track_now') }}</span>@endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ========================= FAQ + GUIDES ========================= --}}
    <section class="gg-container grid gap-14 py-16 sm:py-24 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:gap-20">
        <div>
            <h2 class="mb-7 text-3xl font-extrabold tracking-tight text-navy">{{ __('site.faq_title') }}</h2>
            <x-site.faqs :faqs="$faqs" />
        </div>
        <div>
            <h2 class="mb-7 text-3xl font-extrabold tracking-tight text-navy">{{ __('site.guides_title') }}</h2>
            <ul class="space-y-6">
                @foreach ($posts as $post)
                    <li>
                        <a href="{{ route('blog.show', $post->slug) }}" class="group block" dir="auto">
                            <span class="font-display text-lg font-bold leading-snug text-navy transition group-hover:text-royal">{{ $post->title }}</span>
                            <span class="mt-1 block text-sm leading-relaxed text-muted">{{ $post->excerpt }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('blog.index') }}" class="link mt-5">{{ __('site.guides_all') }}<x-icon name="arrow-right" class="h-4 w-4 rtl-flip" /></a>
        </div>
    </section>

    <x-site.call scene="us" />
@endsection
