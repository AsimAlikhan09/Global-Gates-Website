@extends('layouts.admin')

@section('title', 'Edit user')

@section('content')
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="panel max-w-4xl p-5 sm:p-8">
        @method('PUT')
        @include('admin.users._form', ['user' => $user])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.users.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-4"
          onsubmit="return confirm('Delete this user?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete user</button>
    </form>
@endsection
