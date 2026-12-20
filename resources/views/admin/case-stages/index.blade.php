@extends('layouts.admin')

@section('title', 'Case Stages')

@section('actions')
    <a href="{{ route('admin.case-stages.create') }}" class="btn-gold">New stage</a>
@endsection

@section('content')
    <div class="panel mb-4 p-4">
        <form id="stage-filters" class="flex gap-2">
            <select name="program_id" aria-label="Filter by program" class="ctl">
                <option value="">All programs</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}">{{ $program->name }}</option>
                @endforeach
            </select>
            <button class="abtn abtn-primary">Filter</button>
        </form>
    </div>

    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        initAdminTable({
            url: '{{ route('admin.case-stages.datatable') }}',
            headers: @json($headers),
            filterForm: '#stage-filters',
            params: ['program_id'],
        });
    </script>
@endpush
