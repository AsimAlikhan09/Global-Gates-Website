@extends('layouts.admin')

@section('title', $country->name)

@section('content')
    <x-admin.form :action="route('admin.countries.update', $country)" :back="route('admin.countries.index')" update :delete="route('admin.countries.destroy', $country)" delete-label="Delete country">
        @include('admin.countries._form')
    </x-admin.form>
@endsection
