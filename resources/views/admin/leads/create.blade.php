@extends('layouts.admin')

@section('title', 'New lead')

@section('content')
    <x-admin.form :action="route('admin.leads.store')" :back="route('admin.leads.index')" save="Add lead">
        @include('admin.leads._form', ['lead' => null])
    </x-admin.form>
@endsection
