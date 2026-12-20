@extends('layouts.admin')

@section('title', 'Programs')

@section('actions')
    <a href="{{ route('admin.programs.create') }}" class="btn-gold">New program</a>
@endsection

@section('content')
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
