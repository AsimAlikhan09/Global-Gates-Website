@extends('layouts.admin')

@section('title', 'Edit country')

@section('content')
    <form method="POST" action="{{ route('admin.countries.update', $country) }}" class="panel max-w-4xl p-5 sm:p-8">
        @method('PUT')
        @include('admin.countries._form', ['country' => $country])
        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Save</button>
            <a href="{{ route('admin.countries.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.countries.destroy', $country) }}" class="mt-4"
          onsubmit="return confirm('Delete this country?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete country</button>
    </form>
@endsection
