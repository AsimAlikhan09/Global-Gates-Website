@extends('layouts.admin')

@section('title', 'Live Chat')

@section('content')
    <form id="chat-filters" class="mb-4 grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-4">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
            @endforeach
        </select>
        <select name="unread" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All conversations</option>
            <option value="1">Unread only</option>
        </select>
        <div class="flex gap-2 sm:col-span-2">
            <button class="rounded-lg bg-royal px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </div>
    </form>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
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
        if (window.GGChatAdmin) {
            window.GGChatAdmin.onVisitorMessage(function () {
                chatInboxTable.ajax.reload(null, false);
            });
        }
    </script>
@endpush
