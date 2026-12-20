@extends('layouts.admin')

@section('title', 'New country')

@section('content')
    <x-admin.form :action="route('admin.countries.store')" :back="route('admin.countries.index')">
        @include('admin.countries._form', ['country' => null])
    </x-admin.form>
@endsection
