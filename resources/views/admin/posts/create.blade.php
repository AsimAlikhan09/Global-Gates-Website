@extends('layouts.admin')

@section('title', 'New post')

@section('content')
    <form method="POST" action="{{ route('admin.posts.store') }}" class="panel max-w-4xl p-5 sm:p-8">
        @include('admin.posts._form', ['post' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.posts.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
