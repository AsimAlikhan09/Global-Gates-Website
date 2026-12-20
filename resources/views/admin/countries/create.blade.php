@extends('layouts.admin')

@section('title', 'New country')

@section('content')
    <form method="POST" action="{{ route('admin.countries.store') }}" class="max-w-2xl panel p-5">
        @include('admin.countries._form', ['country' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.countries.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
