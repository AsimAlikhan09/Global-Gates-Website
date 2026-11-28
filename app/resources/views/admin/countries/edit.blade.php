@extends('layouts.admin')

@section('title', 'Edit country')

@section('content')
    <form method="POST" action="{{ route('admin.countries.update', $country) }}" class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        @method('PUT')
        @include('admin.countries._form', ['country' => $country])
        <div class="mt-5 flex gap-3">
            <button class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">Save</button>
            <a href="{{ route('admin.countries.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.countries.destroy', $country) }}" class="mt-4"
          onsubmit="return confirm('Delete this country?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete country</button>
    </form>
@endsection
