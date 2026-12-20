@extends('layouts.admin')

@section('title', 'Activity Log')

@section('content')
    <form id="activity-filters" class="filter-bar panel p-4">
        <select name="action" aria-label="Filter by action" class="ctl">
            <option value="">All actions</option>
            @foreach ($actions as $action)
                <option value="{{ $action }}">{{ $action }}</option>
            @endforeach
        </select>
        <select name="user_id" aria-label="Filter by user" class="ctl">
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
            url: '{{ route('admin.activity-logs.datatable') }}',
            headers: @json($headers),
            filterForm: '#activity-filters',
            params: ['action', 'user_id', 'from', 'to'],
        });
    </script>
@endpush
