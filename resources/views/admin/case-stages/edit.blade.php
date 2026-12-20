@extends('layouts.admin')

@section('title', 'Edit case stage')

@section('content')
    <form method="POST" action="{{ route('admin.case-stages.update', $stage) }}" class="panel max-w-4xl p-5 sm:p-8">
        @csrf
        @method('PUT')
        @include('admin.case-stages._form', ['stage' => $stage])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.case-stages.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
