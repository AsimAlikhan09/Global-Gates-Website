@extends('layouts.admin')

@section('title', 'Cases')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.cases.create') }}" class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">New case</a>
    </div>

    <form id="case-filters" class="mb-4 grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-3 lg:grid-cols-5">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}">{{ ucfirst(str_replace('_', ' ', $status->value)) }}</option>
            @endforeach
        </select>
        <select name="program_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All programs</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}">{{ $program->name }}</option>
            @endforeach
        </select>
        <select name="stage_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All stages</option>
            @foreach ($stages as $stage)
                <option value="{{ $stage->id }}">{{ $stage->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <div class="flex gap-2">
            <input type="date" name="to" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </div>
    </form>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.cases.datatable') }}',
            headers: @json($headers),
            filterForm: '#case-filters',
            params: ['status', 'program_id', 'stage_id', 'from', 'to'],
        });
    </script>
@endpush
