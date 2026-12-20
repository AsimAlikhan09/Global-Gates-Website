@extends('layouts.admin')

@section('title', 'Blog Posts')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.posts.create') }}" class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">New post</a>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-4">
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
