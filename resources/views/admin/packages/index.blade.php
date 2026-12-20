@extends('layouts.admin')

@section('title', 'Packages')

@section('actions')
    <a href="{{ route('admin.packages.create') }}" class="btn-gold">New package</a>
@endsection

@section('content')
    <form id="package-filters" class="filter-bar panel p-4">
        <select name="service_id" aria-label="Filter by service" class="ctl" onchange="this.form.requestSubmit()">
            <option value="">All services</option>
            @foreach ($services as $service)<option value="{{ $service->id }}">{{ $service->name }}</option>@endforeach
        </select>
    </form>
    <div class="panel p-4"><table id="dt" class="display w-full"></table></div>
@endsection

@push('scripts')
    <script>initAdminTable({ url: @json(route('admin.packages.datatable')), headers: @json($headers), filterForm: '#package-filters', params: ['service_id'] });</script>
@endpush
