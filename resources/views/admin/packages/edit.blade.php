@extends('layouts.admin')

@section('title', $package->name)

@section('content')
    <x-admin.form :action="route('admin.packages.update', $package)" :back="route('admin.packages.index')" update :delete="route('admin.packages.destroy', $package)" delete-label="Delete package">
        @include('admin.packages._form')
    </x-admin.form>
@endsection
