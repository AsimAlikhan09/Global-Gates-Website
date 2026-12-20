@extends('layouts.admin')

@section('title', 'Services')

@section('actions')
    <a href="{{ route('admin.services.create') }}" class="btn-gold">New service</a>
@endsection

@section('content')
    <div class="panel p-4"><table id="dt" class="display w-full"></table></div>
@endsection

@push('scripts')
    <script>initAdminTable({ url: @json(route('admin.services.datatable')), headers: @json($headers) });</script>
@endpush
