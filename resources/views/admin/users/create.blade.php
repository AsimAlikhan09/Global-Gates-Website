@extends('layouts.admin')

@section('title', 'New user')

@section('content')
    <form method="POST" action="{{ route('admin.users.store') }}" class="panel max-w-4xl p-5 sm:p-8">
        @include('admin.users._form', ['user' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.users.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
