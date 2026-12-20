@extends('layouts.admin')

@section('title', 'Eligibility Forms')

@section('actions')
    <a href="{{ route('admin.eligibility-forms.create') }}" class="btn-gold">New form</a>
@endsection

@section('content')
    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.eligibility-forms.datatable') }}',
            headers: @json($headers),
        });
    </script>
@endpush
