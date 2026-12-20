@extends('layouts.admin')

@section('title', $program->name)

@section('content')
    <x-admin.form :action="route('admin.programs.update', $program)" :back="route('admin.programs.index')" update :delete="route('admin.programs.destroy', $program)" delete-label="Delete program">
        @include('admin.programs._form')
    </x-admin.form>
@endsection
