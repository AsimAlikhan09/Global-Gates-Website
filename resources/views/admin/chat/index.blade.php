@extends('layouts.admin')

@section('title', 'Live Chat')

@section('content')
    <form id="chat-filters" class="filter-bar panel p-4">
        <select name="status" aria-label="Filter by status" class="ctl">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
            @endforeach
        </select>
        <select name="unread" aria-label="Filter by unread" class="ctl">
            <option value="">All conversations</option>
            <option value="1">Unread only</option>
        </select>
        <div>
            <button class="abtn abtn-primary">Filter</button>
        </div>
    </form>

    <div class="panel p-4">
        <table id="dt" class="display w-full"></table>
    </div>
@endsection

@push('scripts')
    <script>
        var chatInboxTable = initAdminTable({
            url: '{{ route('admin.chat.datatable') }}',
            headers: @json($headers),
            filterForm: '#chat-filters',
            params: ['status', 'unread'],
        });

        // Refresh the inbox whenever a new visitor message arrives.
        document.addEventListener('DOMContentLoaded', function () {
            if (! window.GGChatAdmin) return;
            window.GGChatAdmin.onVisitorMessage(function () {
                chatInboxTable.ajax.reload(null, false);
            });
        });
    </script>
@endpush
