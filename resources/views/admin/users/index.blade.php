@extends('layouts.admin')

@section('title', 'Users')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="btn-gold">New user</a>
@endsection

@section('content')
    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.users.datatable') }}',
            headers: @json($headers),
        });
    </script>
@endpush
