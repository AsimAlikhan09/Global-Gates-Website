@extends('layouts.admin')

@section('title', $member->name)

@section('content')
    <x-admin.form :action="route('admin.team.update', $member)" :back="route('admin.team.index')" update files :delete="route('admin.team.destroy', $member)" delete-label="Delete team member">
        @include('admin.team._form')
    </x-admin.form>
@endsection
