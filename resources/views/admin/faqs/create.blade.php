@extends('layouts.admin')

@section('title', 'New FAQ')

@section('content')
    <form method="POST" action="{{ route('admin.faqs.store') }}" class="panel max-w-4xl p-5 sm:p-8">
        @include('admin.faqs._form', ['faq' => null])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.faqs.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
