@extends('layouts.admin')

@section('title', 'New program')

@section('content')
    <form method="POST" action="{{ route('admin.programs.store') }}" class="panel max-w-4xl p-5 sm:p-8">
        @include('admin.programs._form', ['program' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.programs.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
