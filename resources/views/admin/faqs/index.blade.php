@extends('layouts.admin')

@section('title', 'FAQs')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.faqs.create') }}" class="abtn abtn-primary">New FAQ</a>
    </div>
    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.faqs.datatable') }}',
            headers: @json($headers),
        });
    </script>
@endpush
