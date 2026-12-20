@extends('layouts.admin')

@section('title', 'Blog Posts')

@section('actions')
    <a href="{{ route('admin.posts.create') }}" class="btn-gold">New post</a>
@endsection

@section('content')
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
