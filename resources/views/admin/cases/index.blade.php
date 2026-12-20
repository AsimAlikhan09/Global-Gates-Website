@extends('layouts.admin')

@section('title', 'Cases')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.cases.create') }}" class="abtn abtn-primary">New case</a>
    </div>

    <form id="case-filters" class="filter-bar panel p-4">
        <select name="status" aria-label="Filter by status" class="ctl">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}">{{ ucfirst(str_replace('_', ' ', $status->value)) }}</option>
            @endforeach
        </select>
        <select name="program_id" aria-label="Filter by program" class="ctl">
            <option value="">All programs</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}">{{ $program->name }}</option>
            @endforeach
        </select>
        <select name="stage_id" aria-label="Filter by stage" class="ctl">
            <option value="">All stages</option>
            @foreach ($stages as $stage)
                <option value="{{ $stage->id }}">{{ $stage->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" aria-label="From date" class="ctl">
        <div>
            <input type="date" name="to" aria-label="To date" class="ctl">
            <button class="abtn abtn-primary">Filter</button>
        </div>
    </form>

    <div class="panel p-4">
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
