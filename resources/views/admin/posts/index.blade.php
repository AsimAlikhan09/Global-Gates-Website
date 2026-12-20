@extends('layouts.admin')

@section('title', 'Blog posts')

@section('actions')
    <a href="{{ route('admin.posts.create') }}" class="btn-gold">New post</a>
@endsection

@section('content')
    <form id="post-filters" class="filter-bar panel p-4" onchange="this.requestSubmit()">
        <select name="state" aria-label="Filter by status" class="ctl">
            <option value="">Drafts, scheduled and published</option>
            <option value="draft">Drafts</option>
            <option value="scheduled">Scheduled</option>
            <option value="published">Published</option>
        </select>
        <select name="category" aria-label="Filter by category" class="ctl">
            <option value="">All categories</option>
            @foreach ($categories as $category)<option>{{ $category }}</option>@endforeach
        </select>
    </form>
    <div class="panel p-4"><table id="dt" class="display w-full"></table></div>
@endsection

@push('scripts')
    <script>initAdminTable({ url: @json(route('admin.posts.datatable')), headers: @json($headers), filterForm: '#post-filters', params: ['state', 'category'] });</script>
@endpush
