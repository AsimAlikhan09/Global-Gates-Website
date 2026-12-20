@extends('layouts.admin')

@section('title', 'New post')

@section('content')
    <form method="POST" action="{{ route('admin.posts.store') }}" class="max-w-2xl panel p-5">
        @include('admin.posts._form', ['post' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.posts.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
