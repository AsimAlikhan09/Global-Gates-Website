{{-- What happens after the check, told as one route from Pakistan outwards. --}}
<section class="gg-container py-16 sm:py-24">
    <div class="grid gap-12 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-20">
        <div class="lg:sticky lg:top-28 lg:self-start">
            <h2 class="max-w-md text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">{{ __('site.journey_title') }}</h2>
            <p class="mt-4 max-w-md text-body-lg text-muted">{{ __('site.journey_lead') }}</p>
            <x-site.gate scene="pk" class="mt-10 hidden h-80 w-64 lg:block" />
        </div>
        <ol class="flightpath">
            @foreach (__('site.steps') as [$title, $text])
                <li class="reveal">
                    <span class="flightpath-stop num">{{ $loop->iteration }}</span>
                    <div>
                        <h3 class="text-h3 text-navy">{{ $title }}</h3>
                        <p class="mt-1.5 max-w-md leading-relaxed text-muted">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
