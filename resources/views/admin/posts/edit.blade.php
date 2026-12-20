@extends('layouts.admin')

@section('title', 'Edit post')

@section('content')
    <x-admin.form :action="route('admin.posts.update', $post)" :back="route('admin.posts.index')" update files :delete="route('admin.posts.destroy', $post)" delete-label="Delete post" class="!max-w-none">
        @include('admin.posts._form')
        <x-slot:actions><a href="{{ route('admin.posts.preview', $post) }}" target="_blank" rel="noopener" class="abtn abtn-quiet">Preview saved version</a></x-slot:actions>
    </x-admin.form>
@endsection
