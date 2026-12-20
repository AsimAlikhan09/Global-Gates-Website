@extends('layouts.app')

@section('title', __('site.lost_title'))
@section('robots', 'noindex')
@inject('countries', 'App\Services\CountryService')

@section('content')
    <x-site.page-hero :title="__('site.lost_title')" :lead="__('site.lost_text')" scene="default">
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="btn-gold">{{ __('ui.nav_home') }}</a>
            @foreach ($countries->destinations() as $place)
                <a href="{{ route('countries.show', $place->slug) }}" class="btn-ghost-light">{{ trans('site.places')[$place->flag] ?? $place->name }}</a>
            @endforeach
        </div>
    </x-site.page-hero>
@endsection
