@extends('layouts.admin')

@section('title', 'Case Stages')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <form id="stage-filters" class="flex gap-2">
            <select name="program_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All programs</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}">{{ $program->name }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
        <a href="{{ route('admin.case-stages.create') }}" class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">New stage</a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.case-stages.datatable') }}',
            headers: @json($headers),
            filterForm: '#stage-filters',
            params: ['program_id'],
        });
    </script>
@endpush
