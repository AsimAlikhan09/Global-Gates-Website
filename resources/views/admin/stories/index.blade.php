@extends('layouts.admin')

@section('title', 'Stories')

@section('actions')
    <a href="{{ route('admin.stories.create') }}" class="btn-gold">New story</a>
@endsection

@section('content')
    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.stories.datatable') }}',
            headers: @json($headers),
        });
    </script>
@endpush
