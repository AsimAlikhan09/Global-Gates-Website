@extends('layouts.admin')

@section('title', 'Stories')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.stories.create') }}" class="abtn abtn-primary">New story</a>
    </div>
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
