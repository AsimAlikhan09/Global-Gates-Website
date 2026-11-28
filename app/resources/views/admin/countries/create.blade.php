@extends('layouts.admin')

@section('title', 'New country')

@section('content')
    <form method="POST" action="{{ route('admin.countries.store') }}" class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        @include('admin.countries._form', ['country' => null])
        <div class="mt-5 flex gap-3">
            <button class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">Save</button>
            <a href="{{ route('admin.countries.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600">Cancel</a>
        </div>
    </form>
@endsection
