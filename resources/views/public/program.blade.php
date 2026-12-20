@extends('layouts.app')

@section('title', $program->name)

@section('meta_description', \Illuminate\Support\Str::limit($program->summary, 150))

@push('meta')
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $program->country->name, 'item' => route('countries.show', $program->country->slug)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $program->name, 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>
    @if ($program->faqs->isNotEmpty())
        <script type="application/ld+json">
            {!! json_encode([
                '@@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $program->faqs->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                ])->values(),
            ], JSON_UNESCAPED_SLASHES) !!}
        </script>
    @endif
@endpush

@section('content')
    @php $place = trans('site.places')[$program->country->flag] ?? $program->country->name; @endphp

    <x-site.page-hero :title="$program->name" :lead="$program->summary" :scene="$program->country->flag"
                      :crumbs="[$place => route('countries.show', $program->country->slug)]">
        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a href="{{ route('eligibility.create', $program->slug) }}" class="btn-gold">{{ __('site.start_check') }}</a>
            <a href="{{ route('booking.create', ['program' => $program->id]) }}" class="btn-ghost-light">{{ __('ui.cta_book') }}</a>
        </div>
    </x-site.page-hero>

    <div class="gg-container grid gap-12 py-14 sm:py-20 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-16">
        <div class="space-y-16">
            @if (! empty($program->checklist))
                {{-- Ticks live in localStorage only; nothing is sent to the server. --}}
                <section id="checklist" class="scroll-mt-24"
                         x-data="{
                             key: 'gg_checklist_{{ $program->id }}', total: {{ count($program->checklist) }}, done: [],
                             init() { try { this.done = JSON.parse(localStorage.getItem(this.key)) || [] } catch (e) {} this.$watch('done', v => { try { localStorage.setItem(this.key, JSON.stringify(v)) } catch (e) {} }) },
                         }">
                    <h2 class="text-3xl font-extrabold tracking-tight text-navy">{{ __('ui.program_checklist') }}</h2>
                    <p class="mt-3 text-muted">{{ __('site.checklist_hint') }}</p>
                    <div class="mt-6 flex items-center gap-4" aria-live="polite">
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-line"><div class="h-full origin-left rounded-full bg-emerald-600 transition-transform duration-300 rtl:origin-right" style="transform: scaleX(0)" :style="'transform: scaleX(' + done.length / total + ')'"></div></div>
                        <p class="num text-sm font-semibold text-navy" x-text="{{ Js::from(__('site.ready', ['done' => '#D', 'total' => count($program->checklist)])) }}.replace('#D', done.length)"></p>
                    </div>
                    <ul class="mt-4 divide-y divide-line rounded-2xl bg-white shadow-e2">
                        @foreach ($program->checklist as $item)
                            <li>
                                <label class="tick" dir="auto">
                                    <input type="checkbox" value="{{ $loop->index }}" x-model.number="done" class="sr-only">
                                    <span class="tick-box"><x-icon name="check" class="h-4 w-4" stroke="3" /></span>
                                    <span class="tick-text">{{ $item }}</span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-2 flex flex-wrap gap-x-6 print:hidden">
                        <button type="button" onclick="window.print()" class="link text-sm"><x-icon name="print" class="h-4 w-4" />{{ __('site.checklist_print') }}</button>
                        <button type="button" x-show="done.length" x-cloak @click="done = []" class="link text-sm">{{ __('site.checklist_reset') }}</button>
                    </div>
                </section>
            @endif

            @if ($program->faqs->isNotEmpty())
                <section>
                    <h2 class="mb-6 text-3xl font-extrabold tracking-tight text-navy">{{ __('ui.program_faqs') }}</h2>
                    <x-site.faqs :faqs="$program->faqs" />
                </section>
            @endif
        </div>

        <aside class="self-start rounded-2xl bg-white shadow-e3 lg:sticky lg:top-28 print:hidden">
            <div class="p-6">
                <p class="font-display text-2xl font-extrabold text-navy" dir="ltr">{{ $program->code }}</p>
                <p class="text-sm text-muted">{{ $place }}</p>
            </div>
            <div class="border-t-2 border-dashed border-line p-6">
                <h2 class="font-display text-lg font-bold text-navy">{{ __('ui.program_eligibility_title') }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('ui.program_eligibility_text') }}</p>
                <a href="{{ route('eligibility.create', $program->slug) }}" class="btn-primary mt-5 w-full">{{ __('site.start_check') }}</a>
                <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" data-gg-whatsapp="program" class="btn-outline mt-3 w-full">
                    <x-icon name="whatsapp" class="h-5 w-5 text-emerald-600" />{{ __('ui.cta_whatsapp') }}
                </a>
            </div>
        </aside>
    </div>
@endsection
