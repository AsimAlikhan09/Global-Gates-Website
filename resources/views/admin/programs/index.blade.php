@extends('layouts.admin')

@section('title', 'Programs')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.programs.create') }}" class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">New program</a>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.programs.datatable') }}',
            headers: @json($headers),
        });
    </script>
@endpush
