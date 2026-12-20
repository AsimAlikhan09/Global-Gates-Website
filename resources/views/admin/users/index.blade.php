@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.users.create') }}" class="abtn abtn-primary">New user</a>
    </div>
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
