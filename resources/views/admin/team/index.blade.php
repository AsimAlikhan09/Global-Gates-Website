@extends('layouts.admin')

@section('title', 'Team')

@section('actions')
    <a href="{{ route('admin.team.create') }}" class="btn-gold">New team member</a>
@endsection

@section('content')
    <div class="panel p-4"><table id="dt" class="display w-full"></table></div>
@endsection

@push('scripts')
    <script>initAdminTable({ url: @json(route('admin.team.datatable')), headers: @json($headers) });</script>
@endpush
