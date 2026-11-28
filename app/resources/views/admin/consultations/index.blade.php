@extends('layouts.admin')

@section('title', 'Consultations')

@section('content')
    <form id="consultation-filters" class="mb-4 grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-4">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
            @endforeach
        </select>
        <select name="mode" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All modes</option>
            @foreach ($modes as $mode)
                <option value="{{ $mode->value }}">{{ ucfirst($mode->value) }}</option>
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
            url: '{{ route('admin.consultations.datatable') }}',
            headers: @json($headers),
            filterForm: '#consultation-filters',
            params: ['status', 'mode', 'from', 'to'],
        });
    </script>
@endpush
