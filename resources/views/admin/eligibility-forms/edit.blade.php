@extends('layouts.admin')

@section('title', 'Edit eligibility form')

@section('content')
    <form method="POST" action="{{ route('admin.eligibility-forms.update', $form) }}" class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        @method('PUT')
        @include('admin.eligibility-forms._form', ['form' => $form])
        <div class="mt-5 flex gap-3">
            <button class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">Save</button>
            <a href="{{ route('admin.eligibility-forms.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.eligibility-forms.destroy', $form) }}" class="mt-4"
          onsubmit="return confirm('Delete this form?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete form</button>
    </form>
@endsection
