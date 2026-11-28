@extends('layouts.admin')

@section('title', 'Edit program')

@section('content')
    <form method="POST" action="{{ route('admin.programs.update', $program) }}" class="max-w-2xl rounded-xl border border-slate-200 bg-white p-5">
        @method('PUT')
        @include('admin.programs._form', ['program' => $program])
        <div class="mt-5 flex gap-3">
            <button class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">Save</button>
            <a href="{{ route('admin.programs.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600">Cancel</a>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" class="mt-4"
          onsubmit="return confirm('Delete this program?')">
        @csrf
        @method('DELETE')
        <button class="text-sm font-semibold text-rose-600 hover:underline">Delete program</button>
    </form>
@endsection
