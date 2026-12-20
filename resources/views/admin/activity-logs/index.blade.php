@extends('layouts.admin')

@section('title', 'Activity Log')

@section('content')
    <form id="activity-filters" class="mb-4 grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-3 lg:grid-cols-4">
        <select name="action" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All actions</option>
            @foreach ($actions as $action)
                <option value="{{ $action }}">{{ $action }}</option>
            @endforeach
        </select>
        <select name="user_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Anyone</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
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
            url: '{{ route('admin.activity-logs.datatable') }}',
            headers: @json($headers),
            filterForm: '#activity-filters',
            params: ['action', 'user_id', 'from', 'to'],
        });
    </script>
@endpush
