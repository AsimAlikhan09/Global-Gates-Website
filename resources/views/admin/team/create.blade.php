@extends('layouts.admin')

@section('title', 'New team member')

@section('content')
    <x-admin.form :action="route('admin.team.store')" :back="route('admin.team.index')" files>
        @include('admin.team._form', ['member' => null])
    </x-admin.form>
@endsection
