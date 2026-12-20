@extends('layouts.admin')

@section('title', 'Leads')

@section('actions')
    <div class="flex flex-wrap gap-3">
        @can('manage-office')<button type="button" id="lead-export" class="btn-ghost-light"><x-icon name="doc" class="h-4 w-4" />Export</button>@endcan
        <a href="{{ route('admin.leads.create') }}" class="btn-gold">New lead</a>
    </div>
@endsection

@section('content')
    {{-- Where everyone is: one press shows that group --}}
    <div class="stage-tabs" role="group" aria-label="Show leads by status">
        <button type="button" data-status="" aria-pressed="{{ request('status') ? 'false' : 'true' }}"><span>All</span><strong>{{ $counts->sum() }}</strong></button>
        @foreach ($statuses as $status)
            <button type="button" data-status="{{ $status->value }}" aria-pressed="{{ request('status') === $status->value ? 'true' : 'false' }}"><span>{{ ucfirst($status->value) }}</span><strong>{{ $counts[$status->value] ?? 0 }}</strong></button>
        @endforeach
    </div>

    <form id="lead-filters" class="filter-bar panel p-4">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <select name="service_id" aria-label="Filter by service" class="ctl">
            <option value="">All services</option>
            @foreach ($services as $service)<option value="{{ $service->id }}" @selected(request('service_id') == $service->id)>{{ $service->name }}</option>@endforeach
        </select>
        <select name="package_id" aria-label="Filter by package" class="ctl">
            <option value="">All packages</option>
            @foreach ($services as $service)
                @if ($service->packages->isNotEmpty())
                    <optgroup label="{{ $service->name }}">@foreach ($service->packages as $package)<option value="{{ $package->id }}">{{ $package->name }}</option>@endforeach</optgroup>
                @endif
            @endforeach
        </select>
        <select name="program_id" aria-label="Filter by programme" class="ctl">
            <option value="">All programmes</option>
            @foreach ($programs as $program)<option value="{{ $program->id }}">{{ $program->name }}</option>@endforeach
        </select>
        <select name="source" aria-label="Filter by where they came from" class="ctl">
            <option value="">Came from anywhere</option>
            @foreach ($sources as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
        </select>
        <select name="band" aria-label="Filter by band" class="ctl">
            <option value="">All bands</option>
            @foreach ($bands as $band)<option value="{{ $band->value }}" @selected(request('band') === $band->value)>{{ Str::headline($band->value) }}</option>@endforeach
        </select>
        <select name="assigned_to" aria-label="Filter by assigned to" class="ctl">
            <option value="">Anyone</option>
            @foreach ($users as $user)<option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach
        </select>
        <div>
            <input type="date" name="from" aria-label="From date" class="ctl">
            <input type="date" name="to" aria-label="To date" class="ctl">
        </div>
        <button type="reset" class="abtn abtn-quiet !flex-none">Clear</button>
    </form>

    <div class="panel overflow-x-auto p-4"><table id="dt" class="display w-full"></table></div>
@endsection

@push('scripts')
    <script>
        (function () {
            var form = document.getElementById('lead-filters');
            var tabs = document.querySelectorAll('.stage-tabs button');
            var show = function (status) {
                form.elements.status.value = status;
                tabs.forEach(function (tab) { tab.setAttribute('aria-pressed', String(tab.dataset.status === status)); });
                form.requestSubmit();
            };

            initAdminTable({
                url: @json(route('admin.leads.datatable')),
                headers: @json($headers),
                filterForm: '#lead-filters',
                search: @json((string) request('q', '')),
                params: ['status', 'service_id', 'package_id', 'program_id', 'source', 'band', 'assigned_to', 'from', 'to'],
            });

            tabs.forEach(function (tab) { tab.addEventListener('click', function () { show(tab.dataset.status); }); });
            form.addEventListener('change', function () { form.requestSubmit(); });
            form.addEventListener('reset', function () { setTimeout(function () { show(''); }); });

            var button = document.getElementById('lead-export');
            if (button) button.addEventListener('click', function () {
                window.location = @json(route('admin.leads.export')) + '?' + new URLSearchParams(new FormData(form));
            });
        })();
    </script>
@endpush
