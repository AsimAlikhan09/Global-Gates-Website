@extends('layouts.app')

@section('title', __('site.services_meta_title'))

@section('meta_description', __('site.services_meta'))

@section('content')
    <x-site.page-hero :title="__('site.services_title')" :lead="__('site.services_lead')" scene="us" />

    <section class="gg-container pt-14 sm:pt-20">
        <h2 class="sr-only">{{ __('site.services_title') }}</h2>
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($services as $service)
                <x-site.arch-card :scene="$service->scene" :icon="$service->icon" :title="$service->tr('name')" :text="$service->tr('summary')" :index="$loop->index" :href="route('services.show', $service->slug)" />
            @empty
                <li class="sm:col-span-2 lg:col-span-4"><x-ui.empty-state icon="globe" :title="__('site.services_empty')" :text="__('site.services_empty_text')" /></li>
            @endforelse
        </ul>
    </section>

    @foreach ($services as $service)
        @continue($service->packages->isEmpty())
        <section class="gg-container pt-16 sm:pt-24" aria-labelledby="packages-{{ $service->slug }}">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
                <h2 id="packages-{{ $service->slug }}" class="text-3xl font-extrabold tracking-tight text-navy">{{ __('site.packages_for', ['service' => $service->tr('name')]) }}</h2>
                <a href="{{ route('services.show', $service->slug) }}" class="link">{{ __('site.service_more') }}<x-icon name="arrow-right" class="h-4 w-4 rtl-flip" /></a>
            </div>
            <ul class="packages mt-8">
                @foreach ($service->packages as $package)<x-site.package-card :package="$package" :index="$loop->index" />@endforeach
            </ul>
        </section>
    @endforeach

    <x-site.journey />
    <x-site.call scene="ie" location="services" />
@endsection
