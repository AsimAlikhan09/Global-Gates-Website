@extends('layouts.admin')

@section('title', 'New eligibility form')

@section('content')
    <form method="POST" action="{{ route('admin.eligibility-forms.store') }}" class="panel max-w-4xl p-5 sm:p-8">
        @include('admin.eligibility-forms._form', ['form' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.eligibility-forms.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
