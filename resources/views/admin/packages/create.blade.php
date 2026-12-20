@extends('layouts.admin')

@section('title', 'New package')

@section('content')
    <x-admin.form :action="route('admin.packages.store')" :back="route('admin.packages.index')">
        @include('admin.packages._form', ['package' => null])
    </x-admin.form>
@endsection
