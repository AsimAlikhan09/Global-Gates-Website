@extends('layouts.admin')

@section('title', 'New program')

@section('content')
    <x-admin.form :action="route('admin.programs.store')" :back="route('admin.programs.index')">
        @include('admin.programs._form', ['program' => null])
    </x-admin.form>
@endsection
