<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Global Gates Admin</title>
    <link rel="stylesheet" href="{{ asset('vendor/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('build/app.css') }}">
    <script src="{{ asset('vendor/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery.dataTables.min.js') }}"></script>
</head>
@php
    $groups = [
        'Client desk' => [
            ['admin.dashboard', 'Dashboard', 'map'],
            ['admin.chat.index', 'Live chat', 'chat'],
            ['admin.leads.index', 'Leads', 'users'],
            ['admin.consultations.index', 'Consultations', 'calendar'],
            ['admin.cases.index', 'Cases', 'passport'],
        ],
        'Website' => [
            ['admin.countries.index', 'Countries', 'globe'],
            ['admin.programs.index', 'Programs', 'plane'],
            ['admin.eligibility-forms.index', 'Eligibility forms', 'target'],
            ['admin.posts.index', 'Blog posts', 'doc'],
            ['admin.stories.index', 'Success stories', 'star'],
            ['admin.faqs.index', 'FAQs', 'question'],
        ],
        'Office' => [
            ['admin.case-stages.index', 'Case stages', 'route'],
            ['admin.activity-logs.index', 'Activity log', 'clock'],
        ],
    ];

    // The users routes are limited to these roles.
    if (in_array(auth()->user()->role, ['owner', 'manager'], true)) {
        $groups['Office'][] = ['admin.users.index', 'Users', 'shield'];
    }

    $jumps = [];
    foreach ($groups as $links) {
        foreach ($links as [$routeName, $label]) {
            $jumps[] = ['label' => $label, 'url' => route($routeName)];
        }
    }
@endphp
<body class="admin min-h-full" x-data="adminShell()" @keydown.window.ctrl.k.prevent="openFinder()" @keydown.window.meta.k.prevent="openFinder()" @keydown.window.escape="nav = finder = false">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

<div x-show="nav" x-cloak x-transition.opacity @click="nav = false" class="fixed inset-0 z-40 bg-navy/50 lg:hidden"></div>

<aside :class="{ 'invisible': ! nav, '-translate-x-full': ! nav }"
       class="invisible fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-line bg-white transition-transform duration-200 lg:visible lg:translate-x-0">
    <a href="{{ route('admin.dashboard') }}" class="flex h-16 shrink-0 items-center gap-3 px-5">
        <span class="admin-crest">GG</span>
        <span class="font-display text-[15px] font-extrabold leading-tight text-navy">Global Gates<span class="block font-body text-xs font-medium text-muted">Consultant office</span></span>
    </a>
    <nav aria-label="Admin" class="flex-1 overflow-y-auto px-3 pb-6">
        @foreach ($groups as $group => $links)
            <p class="px-3 pb-1.5 pt-5 text-xs font-medium text-slate-500">{{ $group }}</p>
            @foreach ($links as [$routeName, $label, $icon])
                <a href="{{ route($routeName) }}" @if (request()->routeIs($routeName, Str::replaceLast('.index', '.*', $routeName))) aria-current="page" @endif class="nav-link">
                    <x-icon :name="$icon" class="h-[18px] w-[18px] shrink-0" />
                    <span class="flex-1">{{ $label }}</span>
                    @if ($routeName === 'admin.chat.index' && $unreadChats > 0)
                        <span class="rounded-full bg-royal px-2 py-0.5 text-xs font-bold text-white">{{ $unreadChats }}<span class="sr-only"> unread</span></span>
                    @endif
                </a>
            @endforeach
        @endforeach
    </nav>
    <div class="flex items-center gap-3 border-t border-line px-5 py-4">
        <span class="avatar">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold text-navy">{{ auth()->user()->name }}</p>
            <p class="text-xs capitalize text-muted">{{ auth()->user()->role }}</p>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="grid h-10 w-10 place-items-center rounded-lg text-muted transition hover:bg-slate-100 hover:text-navy" aria-label="Log out" title="Log out"><x-icon name="logout" class="h-[18px] w-[18px]" /></button>
        </form>
    </div>
</aside>

<div class="min-h-full lg:pl-64">
    <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-white px-4 sm:px-6">
        <button @click="nav = true" class="grid h-10 w-10 place-items-center rounded-lg border border-line text-navy lg:hidden" aria-label="Open menu"><x-icon name="menu" /></button>
        <h1 class="min-w-0 flex-1 truncate font-display text-lg font-bold text-navy">@yield('title', 'Dashboard')</h1>
        <button @click="openFinder()" class="flex h-10 items-center gap-2 rounded-lg border border-line bg-marble px-3 text-sm text-muted transition hover:border-royal sm:w-64" aria-label="Find a lead or page">
            <x-icon name="search" class="h-4 w-4" />
            <span class="hidden flex-1 text-left sm:block">Find a lead or page</span>
            <kbd class="hidden font-body text-xs text-slate-500 sm:block">Ctrl K</kbd>
        </button>
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="grid h-10 w-10 place-items-center rounded-lg text-muted transition hover:bg-slate-100 hover:text-navy" aria-label="View website" title="View website"><x-icon name="external" class="h-[18px] w-[18px]" /></a>
    </header>

    <main id="main" class="mx-auto max-w-[1400px] p-4 sm:p-6">
        @if (session('status'))
            <div role="status" class="mb-5 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"><x-icon name="check" class="h-4 w-4" />{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>

<div x-show="finder" x-cloak class="fixed inset-0 z-50 flex items-start justify-center bg-navy/50 px-4 pt-[12vh]" @click.self="finder = false">
    <div role="dialog" aria-modal="true" aria-label="Find a lead or page" class="w-full max-w-lg overflow-hidden rounded-xl bg-white shadow-e3">
        <form @submit.prevent="go()" class="flex items-center gap-3 border-b border-line px-4">
            <x-icon name="search" class="h-5 w-5 text-muted" />
            <input x-ref="finder" x-model="term" @input="pick = 0" @keydown.down.prevent="pick = Math.min(pick + 1, results.length - 1)" @keydown.up.prevent="pick = Math.max(pick - 1, 0)"
                   type="text" autocomplete="off" aria-label="Search" placeholder="Client name, phone or page" class="h-14 w-full bg-transparent text-base text-ink !outline-none placeholder:text-slate-500">
        </form>
        <ul class="max-h-80 overflow-y-auto p-2">
            <template x-for="(item, i) in results" :key="item.url">
                <li><a :href="item.url" @mouseenter="pick = i" :class="pick === i ? 'bg-ice text-navy' : 'text-ink'" class="block rounded-lg px-3 py-2.5 text-sm font-medium" x-text="item.label"></a></li>
            </template>
        </ul>
    </div>
</div>

<script>
    function adminShell() {
        return {
            nav: false, finder: false, term: '', pick: 0,
            jumps: @json($jumps),
            leads: @json(route('admin.leads.index')),
            get results() {
                var term = this.term.trim();
                var found = this.jumps.filter(function (j) { return j.label.toLowerCase().includes(term.toLowerCase()); });
                return term ? found.concat([{ label: 'Search leads for “' + term + '”', url: this.leads + '?q=' + encodeURIComponent(term) }]) : found;
            },
            openFinder() { this.finder = true; this.term = ''; this.pick = 0; this.$nextTick(() => this.$refs.finder.focus()); },
            go() { if (this.results[this.pick]) window.location = this.results[this.pick].url; },
        };
    }
</script>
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
                className: (h.type === 'number' || h.type === 'action') ? 'text-right' : (/^date/.test(h.type) ? 'whitespace-nowrap' : ''),
                render: function (data, type, row) {
                    if (h.type === 'date') return data ? new Date(data).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';
                    if (h.type === 'datetime') return data ? new Date(data).toLocaleString('en-GB', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—';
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
                        return '<a href="' + String(h.href || '').replace(':id', row[o.idKey || 'id']) + '" class="row-link">' + (h.label || 'View') + '</a>';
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
            lengthMenu: [15, 30, 50, 100],
            search: { search: o.search || '' },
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
                emptyTable: 'Nothing here yet',
                zeroRecords: 'No matches. Try clearing a filter.',
                paginate: { previous: 'Previous', next: 'Next' },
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
