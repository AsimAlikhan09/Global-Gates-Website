@extends('layouts.admin')

@section('title', 'Countries')

@section('actions')
    <a href="{{ route('admin.countries.create') }}" class="btn-gold">New country</a>
@endsection

@section('content')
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
