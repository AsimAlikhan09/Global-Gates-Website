@extends('layouts.admin')

@section('title', 'New case stage')

@section('content')
    <form method="POST" action="{{ route('admin.case-stages.store') }}" class="max-w-2xl panel p-5">
        @csrf
        @include('admin.case-stages._form')
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.case-stages.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
