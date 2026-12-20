@extends('layouts.admin')

@section('title', 'Edit eligibility form')

@section('content')
    <form method="POST" action="{{ route('admin.eligibility-forms.update', $form) }}" class="panel max-w-4xl p-5 sm:p-8">
        @method('PUT')
        @include('admin.eligibility-forms._form', ['form' => $form])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.eligibility-forms.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.eligibility-forms.destroy', $form) }}" class="mt-4"
          onsubmit="return confirm('Delete this form?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete form</button>
    </form>
@endsection
