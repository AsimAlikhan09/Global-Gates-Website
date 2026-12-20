@extends('layouts.admin')

@section('title', 'Edit program')

@section('content')
    <form method="POST" action="{{ route('admin.programs.update', $program) }}" class="panel max-w-4xl p-5 sm:p-8">
        @method('PUT')
        @include('admin.programs._form', ['program' => $program])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.programs.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" class="mt-4"
          onsubmit="return confirm('Delete this program?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete program</button>
    </form>
@endsection
