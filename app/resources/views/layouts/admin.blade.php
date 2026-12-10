<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Global Gates Admin</title>
    <link rel="stylesheet" href="{{ asset('build/app.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/jquery.dataTables.min.css') }}">
    <style>
        table.dataTable thead th { font-size: .7rem; text-transform: uppercase; letter-spacing: .04em; color: #475569; cursor: pointer; white-space: nowrap; }
        table.dataTable tbody td { font-size: .82rem; }
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select { border: 1px solid #cbd5e1; border-radius: .5rem; padding: .35rem .6rem; font-size: .8rem; }
        .dataTables_wrapper .dataTables_filter { margin-bottom: .5rem; }
    </style>
    <script src="{{ asset('vendor/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery.dataTables.min.js') }}"></script>
</head>
<body class="h-full bg-slate-100 text-slate-800">
<div x-data="{ open: false }" class="min-h-full">
    <aside x-show="open" @click.outside="open = false" x-cloak
           class="fixed inset-y-0 left-0 z-40 w-64 overflow-y-auto bg-navy px-4 py-6 text-slate-300 lg:block">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-2 pb-6">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-white font-display text-sm font-extrabold text-navy">GG</span>
            <span class="font-display text-lg font-extrabold text-white">Admin</span>
        </a>
        <nav class="space-y-1 text-sm">
            @php
                $links = [
                    ['admin.dashboard', 'Dashboard'],
                    ['admin.chat.index', 'Live Chat'],
                    ['admin.leads.index', 'Leads'],
                    ['admin.consultations.index', 'Consultations'],
                    ['admin.cases.index', 'Cases'],
                    ['admin.case-stages.index', 'Case Stages'],
                    ['admin.countries.index', 'Countries'],
                    ['admin.programs.index', 'Programs'],
                    ['admin.eligibility-forms.index', 'Eligibility Forms'],
                    ['admin.posts.index', 'Blog Posts'],
                    ['admin.stories.index', 'Stories'],
                    ['admin.faqs.index', 'FAQs'],
                    ['admin.activity-logs.index', 'Activity Log'],
                    ['admin.users.index', 'Users'],
                ];
            @endphp
            @foreach ($links as [$routeName, $label])
                @continue(! Route::has($routeName))
                <a href="{{ route($routeName) }}"
                   class="block rounded-lg px-3 py-2 transition {{ request()->routeIs($routeName) ? 'bg-white/10 font-semibold text-white' : 'hover:bg-white/5 hover:text-white' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white/90 px-5 py-3 backdrop-blur">
            <div class="flex items-center gap-3">
                <button @click="open = ! open" class="rounded-lg border border-slate-300 p-2 lg:hidden">
                    <span class="block h-4 w-4 border-y-2 border-t-2 border-slate-600"></span>
                </button>
                <h1 class="font-display text-lg font-bold text-navy">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('home') }}" target="_blank" class="text-slate-500 hover:text-navy">View site</a>
                <span class="font-medium text-slate-700">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">Log out</button>
                </form>
            </div>
        </header>

        <main class="p-5">
            @if (session('status'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('vendor/alpine.min.js') }}" defer></script>
<script src="{{ asset('vendor/pusher.min.js') }}" defer></script>
<script>
    window.GGChatConfig = {
        enabled: @json((bool) config('chat.enabled')),
        key: @json(config('chat.ws.key')),
        host: @json(config('chat.ws.host')),
        port: @json((int) config('chat.ws.port')),
        scheme: @json(config('chat.ws.scheme')),
        feed: @json(route('admin.chat.feed')),
        index: @json(route('admin.chat.index')),
    };
</script>
<script src="{{ asset('build/admin-chat.js') }}" defer></script>
<script>
    function initAdminTable(o) {
        var headers = o.headers;
        var columns = headers.map(function (h) {
            return {
                data: h.value,
                name: h.name || '',
                title: h.title,
                orderable: false,
                searchable: h.searchable !== false,
                className: (h.type === 'number' || h.type === 'action') ? 'text-right' : '',
                render: function (data, type, row) {
                    if (h.type === 'date') return data ? new Date(data).toLocaleDateString() : '—';
                    if (h.type === 'datetime') return data ? new Date(data).toLocaleString() : '—';
                    if (h.type === 'number') return data === null ? '—' : data;
                    if (h.type === 'bool') {
                        return data
                            ? '<span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Yes</span>'
                            : '<span class="inline-flex rounded-full bg-slate-200 px-2 py-0.5 text-xs font-semibold text-slate-600">No</span>';
                    }
                    if (h.type === 'map') {
                        var label = (h.map && h.map[data]) || data || '—';
                        var cls = (h.class && h.class[data]) || 'bg-slate-200 text-slate-600';
                        return '<span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold ' + cls + '">' + label + '</span>';
                    }
                    if (h.type === 'action') {
                        return '<a href="' + String(h.href || '').replace(':id', row[o.idKey || 'id']) + '" class="font-medium text-royal hover:underline">' + (h.label || 'View') + '</a>';
                    }
                    return (data === null || data === '') ? '—' : data;
                }
            };
        });

        var state = {
            sortBy: o.orderKey || (headers[2] ? headers[2].name : null),
            sortDir: o.sortDir || 'desc'
        };

        var table = $(o.table || '#dt').DataTable({
            processing: true,
            serverSide: true,
            ordering: false,
            autoWidth: false,
            pageLength: 15,
            ajax: {
                url: o.url,
                data: function (d) {
                    d.sort_by = state.sortBy;
                    d.sort_direction = state.sortDir;
                    (o.params || []).forEach(function (key) {
                        var el = document.querySelector('[name="' + key + '"]');
                        d[key] = el ? el.value : '';
                    });
                }
            },
            columns: columns,
            language: {
                search: '',
                searchPlaceholder: 'Search…',
                processing: 'Loading…',
                emptyTable: 'No records found',
                lengthMenu: 'Show _MENU_',
                info: 'Showing _START_–_END_ of _TOTAL_'
            }
        });

        $(o.table || '#dt').find('thead').on('click', 'th', function () {
            var h = headers[$(this).index()];
            if (!h || h.type === 'action' || h.sortable === false) return;
            state.sortDir = (state.sortBy === h.name && state.sortDir === 'asc') ? 'desc' : 'asc';
            state.sortBy = h.name;
            $(o.table || '#dt').find('thead th').removeClass('text-royal');
            $(this).addClass('text-royal');
            table.ajax.reload();
        });

        if (o.filterForm) {
            $(o.filterForm).on('submit', function (e) {
                e.preventDefault();
                table.ajax.reload();
            });
        }

        return table;
    }
</script>
@stack('scripts')
</body>
</html>
