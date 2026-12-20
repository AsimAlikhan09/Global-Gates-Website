@extends('layouts.admin')

@section('title', 'New eligibility form')

@section('content')
    <form method="POST" action="{{ route('admin.eligibility-forms.store') }}" class="max-w-2xl panel p-5">
        @include('admin.eligibility-forms._form', ['form' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.eligibility-forms.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
