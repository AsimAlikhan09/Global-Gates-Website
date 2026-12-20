@extends('layouts.admin')

@section('title', 'FAQs')

@section('actions')
    <a href="{{ route('admin.faqs.create') }}" class="btn-gold">New FAQ</a>
@endsection

@section('content')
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
