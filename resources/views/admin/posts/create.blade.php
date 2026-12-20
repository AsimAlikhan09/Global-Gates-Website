@extends('layouts.admin')

@section('title', 'New post')

@section('content')
    <x-admin.form :action="route('admin.posts.store')" :back="route('admin.posts.index')" files class="!max-w-none">
        @include('admin.posts._form', ['post' => null])
    </x-admin.form>
@endsection
