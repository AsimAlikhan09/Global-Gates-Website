@extends('layouts.admin')

@section('title', 'Eligibility Forms')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.eligibility-forms.create') }}" class="abtn abtn-primary">New form</a>
    </div>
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
