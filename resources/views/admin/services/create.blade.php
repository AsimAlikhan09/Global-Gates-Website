@extends('layouts.admin')

@section('title', 'New service')

@section('content')
    <x-admin.form :action="route('admin.services.store')" :back="route('admin.services.index')">
        @include('admin.services._form', ['service' => null])
    </x-admin.form>
@endsection
