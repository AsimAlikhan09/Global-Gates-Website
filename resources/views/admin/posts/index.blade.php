@extends('layouts.admin')

@section('title', 'Blog Posts')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.posts.create') }}" class="abtn abtn-primary">New post</a>
    </div>
    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.posts.datatable') }}',
            headers: @json($headers),
        });
    </script>
@endpush
