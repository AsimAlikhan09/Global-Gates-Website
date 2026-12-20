@extends('layouts.app')

@section('title', app()->getLocale() === 'ur' ? $service->tr('name') : ($service->meta_title ?: $service->name))

@section('meta_description', Str::limit(app()->getLocale() === 'ur' ? $service->tr('summary') : ($service->meta_description ?: $service->summary), 155))

@push('meta')
    <x-site.breadcrumbs :items="[__('ui.nav_services') => route('services'), $service->tr('name') => url()->current()]" />
    <script type="application/ld+json">
{"@@context":"https://schema.org","@@type":"Service","name":{!! Js::encode($service->name) !!},"description":{!! Js::encode($service->summary) !!},"url":{!! Js::encode(url()->current()) !!},"areaServed":"PK","provider":{"@@type":"Organization","name":{!! Js::encode($site['company_name']) !!},"url":{!! Js::encode(route('home')) !!}}@if ($service->packages->whereNotNull('price')->isNotEmpty()),"offers":[
@foreach ($service->packages->whereNotNull('price') as $package){"@@type":"Offer","name":{!! Js::encode($package->name) !!},"price":"{{ $package->price }}","priceCurrency":"{{ $package->currency }}"}@unless ($loop->last),@endunless
@endforeach
]@endif}
    </script>
@endpush

@section('content')
    <x-site.page-hero :title="$service->tr('name')" :lead="$service->tr('summary')" :scene="$service->scene" :crumbs="[__('ui.nav_services') => route('services')]">
        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a href="{{ route('contact.create', ['service' => $service->id]) }}" class="btn-gold">{{ __('site.service_ask') }}</a>
            <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="btn-ghost-light">{{ __('ui.cta_book') }}</a>
        </div>
    </x-site.page-hero>

    @if ($service->tr('body') || $service->tr('highlights'))
        <section class="gg-container grid gap-12 pt-14 sm:pt-20 lg:grid-cols-[minmax(0,6fr)_minmax(0,5fr)] lg:gap-20">
            @if ($service->tr('body'))<div class="whitespace-pre-line text-body-lg leading-relaxed text-ink" dir="auto">{{ $service->tr('body') }}</div>@endif
            @if ($service->tr('highlights'))
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-navy">{{ __('site.service_includes') }}</h2>
                    <ul class="mt-5 divide-y divide-line border-y border-line">
                        @foreach ($service->tr('highlights') as $line)<li class="flex gap-3 py-4 font-medium text-navy" dir="auto"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" stroke="2.5" />{{ $line }}</li>@endforeach
                    </ul>
                </div>
            @endif
        </section>
    @endif

    @if ($service->packages->isNotEmpty())
        <section class="gg-container pt-16 sm:pt-24">
            <h2 class="text-3xl font-extrabold tracking-tight text-navy sm:text-4xl">{{ __('site.packages_title') }}</h2>
            <p class="mt-3 max-w-2xl text-body-lg text-muted">{{ __('site.packages_lead') }}</p>
            <ul class="packages mt-9">
                @foreach ($service->packages as $package)<x-site.package-card :package="$package" :index="$loop->index" />@endforeach
            </ul>
        </section>
    @endif

    @if ($service->programs->isNotEmpty())
        <section class="gg-container pt-16 sm:pt-24">
            <div class="overflow-hidden rounded-2xl bg-navy text-white shadow-e3">
                <h2 class="px-4 py-7 text-3xl font-extrabold tracking-tight sm:px-6">{{ __('site.service_programmes') }}</h2>
                <ul>
                    @foreach ($service->programs as $program)<x-site.programme-row :program="$program" :place="trans('site.places')[$program->country->flag] ?? $program->country->name" />@endforeach
                </ul>
            </div>
        </section>
    @endif

    <x-site.journey />
    <x-site.call :scene="$service->scene" location="service" />
@endsection
