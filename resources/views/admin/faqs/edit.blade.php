@extends('layouts.admin')

@section('title', 'Edit FAQ')

@section('content')
    <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" class="panel max-w-4xl p-5 sm:p-8">
        @method('PUT')
        @include('admin.faqs._form', ['faq' => $faq])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.faqs.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="mt-4"
          onsubmit="return confirm('Delete this FAQ?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete FAQ</button>
    </form>
@endsection
