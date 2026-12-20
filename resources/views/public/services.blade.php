@extends('layouts.app')

@section('title', __('ui.nav_services'))

@section('meta_description', 'Tourism, study visa, immigration and citizenship services. Eligibility-first guidance with honest verdicts and no visa guarantees.')

@section('content')
    <x-site.page-hero :title="__('site.services_title')" :lead="__('site.services_lead')" scene="us" />

    <section class="gg-container pt-14 sm:pt-20">
        <h2 class="sr-only">{{ __('site.services_title') }}</h2>
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (__('site.services') as [$icon, $title, $text])
                <x-site.arch-card :scene="['nz', 'ie', 'au', 'us'][$loop->index % 4]" :icon="$icon" :title="$title" :text="$text" :index="$loop->index" />
            @endforeach
        </ul>
    </section>

    <x-site.journey />
    <x-site.call scene="ie" location="services" />
@endsection
