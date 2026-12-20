@extends('layouts.admin')

@section('title', 'Leads')

@section('content')
    <form id="lead-filters" class="filter-bar panel p-4">
        <select name="status" aria-label="Filter by status" class="ctl">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ ucfirst($status->value) }}</option>
            @endforeach
        </select>
        <select name="band" aria-label="Filter by band" class="ctl">
            <option value="">All bands</option>
            @foreach ($bands as $band)
                <option value="{{ $band->value }}" @selected(request('band') === $band->value)>{{ ucfirst(str_replace('_', ' ', $band->value)) }}</option>
            @endforeach
        </select>
        <select name="program_id" aria-label="Filter by program" class="ctl">
            <option value="">All programs</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}">{{ $program->name }}</option>
            @endforeach
        </select>
        <select name="assigned_to" aria-label="Filter by assigned to" class="ctl">
            <option value="">Anyone</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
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
            url: '{{ route('admin.leads.datatable') }}',
            headers: @json($headers),
            filterForm: '#lead-filters',
            search: @json((string) request('q', '')),
            params: ['status', 'band', 'program_id', 'assigned_to', 'from', 'to'],
        });
    </script>
@endpush
