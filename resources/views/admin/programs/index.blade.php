@extends('layouts.admin')

@section('title', 'Programs')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.programs.create') }}" class="abtn abtn-primary">New program</a>
    </div>
    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.programs.datatable') }}',
            headers: @json($headers),
        });
    </script>
@endpush
