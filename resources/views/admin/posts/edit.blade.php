@extends('layouts.admin')

@section('title', 'Edit post')

@section('content')
    <form method="POST" action="{{ route('admin.posts.update', $post) }}" class="panel max-w-4xl p-5 sm:p-8">
        @method('PUT')
        @include('admin.posts._form', ['post' => $post])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.posts.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="mt-4"
          onsubmit="return confirm('Delete this post?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete post</button>
    </form>
@endsection
