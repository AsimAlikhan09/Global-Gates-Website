@extends('layouts.admin')

@section('title', 'Consultations')

@section('content')
    <form id="consultation-filters" class="filter-bar panel p-4">
        <select name="status" aria-label="Filter by status" class="ctl">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
            @endforeach
        </select>
        <select name="mode" aria-label="Filter by mode" class="ctl">
            <option value="">All modes</option>
            @foreach ($modes as $mode)
                <option value="{{ $mode->value }}">{{ ucfirst($mode->value) }}</option>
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
            url: '{{ route('admin.consultations.datatable') }}',
            headers: @json($headers),
            filterForm: '#consultation-filters',
            params: ['status', 'mode', 'from', 'to'],
        });
    </script>
@endpush
