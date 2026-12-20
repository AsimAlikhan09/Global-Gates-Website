@extends('layouts.admin')

@section('title', 'Edit story')

@section('content')
    <form method="POST" action="{{ route('admin.stories.update', $story) }}" class="panel max-w-4xl p-5 sm:p-8">
        @method('PUT')
        @include('admin.stories._form', ['story' => $story])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.stories.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.stories.destroy', $story) }}" class="mt-4"
          onsubmit="return confirm('Delete this story?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete story</button>
    </form>
@endsection
