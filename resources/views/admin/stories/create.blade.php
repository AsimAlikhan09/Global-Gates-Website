@extends('layouts.admin')

@section('title', 'New story')

@section('content')
    <form method="POST" action="{{ route('admin.stories.store') }}" class="max-w-2xl panel p-5">
        @include('admin.stories._form', ['story' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.stories.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
