@extends('layouts.admin')

@section('title', 'Countries')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.countries.create') }}" class="abtn abtn-primary">New country</a>
    </div>
    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.countries.datatable') }}',
            headers: @json($headers),
        });
    </script>
@endpush
