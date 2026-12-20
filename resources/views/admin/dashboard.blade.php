@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        // Pin positions on public/images/world-dots.svg (1240 x 448, equirectangular).
        $home = [800, 124];
        $pins = ['us' => [128, 92], 'ie' => [492, 36], 'au' => [1056, 348], 'nz' => [1212, 408]];
        $labelSide = ['us' => 'below', 'ie' => 'left', 'au' => 'left', 'nz' => 'left'];
        $mapped = $destinations->whereIn('flag', ['us', 'ie', 'au', 'nz']);
        $most = max(1, (int) $destinations->max('total'));

        $local = now('Asia/Karachi');
        $greeting = $local->hour < 12 ? 'Good morning' : ($local->hour < 17 ? 'Good afternoon' : 'Good evening');
        $tasks = [
            [(int) ($by_status['new'] ?? 0), 'new lead to call', 'new leads to call', route('admin.leads.index', ['status' => 'new'])],
            [$followups_due, 'follow-up due today', 'follow-ups due today', '#follow-ups'],
            [$consultations_today, 'consultation today', 'consultations today', route('admin.consultations.index')],
            [$chats_waiting, 'chat waiting for a reply', 'chats waiting for a reply', route('admin.chat.index')],
        ];

        $total = (int) $totals->total;
        $facts = [
            ['Leads in total', $total, null],
            ['New in the last 7 days', (int) $totals->week, null],
            ['Strong eligibility', (int) $totals->strong, $total ? round($totals->strong / $total * 100) . '%' : null],
            ['Already contacted', (int) $totals->contacted, $total ? round($totals->contacted / $total * 100) . '%' : null],
        ];

        $peak = max(4, (int) ceil(((int) $trend->max('total')) / 2) * 2);
        $bands = ['strong' => ['Strong', '#0F8A5F'], 'possible' => ['Possible', '#D9920A'], 'not_yet' => ['Not yet', '#94A3B8'], 'unchecked' => ['No check taken', '#7DA2F2']];
        $verbs = ['case.opened' => 'opened case', 'case.updated' => 'updated case', 'lead.updated' => 'updated lead', 'lead.created' => 'added lead', 'lead.archived' => 'archived lead', 'chat.closed' => 'closed chat'];
    @endphp

    {{-- Route map: where clients want to go, and what needs doing first --}}
    <section class="overflow-hidden rounded-2xl bg-navy text-white" aria-label="Overview">
        <div class="grid lg:grid-cols-[minmax(17rem,1fr)_2.3fr]">
            <div class="p-6 lg:py-8 lg:pl-8 lg:pr-4">
                <p class="text-sm text-sky-soft">{{ $local->format('l, j F') }}</p>
                <h2 class="mt-1 text-2xl font-extrabold leading-tight text-white">{{ $greeting }}, {{ auth()->user()->name }}</h2>
                <ul class="mt-6 space-y-1">
                    @foreach ($tasks as [$count, $one, $many, $url])
                        <li>
                            <a href="{{ $url }}" class="group -mx-2 flex min-h-[44px] items-center gap-3 rounded-lg px-2 transition hover:bg-white/10 {{ $count ? '' : 'text-slate-300' }}">
                                <span class="w-8 text-right font-display text-xl font-extrabold tabular-nums {{ $count ? 'text-gold-soft' : '' }}" data-count>{{ $count }}</span>
                                <span class="flex-1 text-sm">{{ $count === 1 ? $one : $many }}</span>
                                <x-icon name="arrow-right" class="h-4 w-4 opacity-60 transition group-hover:translate-x-0.5 group-hover:opacity-100" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex items-center px-3 pb-8 lg:py-8 lg:pr-8">
                <div class="relative w-full" style="aspect-ratio: 1240 / 448">
                    <img src="{{ asset('images/world-dots.svg') }}" alt="" class="absolute inset-0 h-full w-full">
                    <svg viewBox="0 0 1240 448" class="absolute inset-0 h-full w-full overflow-visible" fill="none" stroke="#E3C567" stroke-linecap="round" aria-hidden="true">
                        @foreach ($mapped as $place)
                            @php
                                [$x, $y] = $pins[$place->flag];
                                $lift = hypot($x - $home[0], $y - $home[1]) * 0.28;
                            @endphp
                            <path pathLength="1" class="route-path is-drawn"
                                  stroke-width="{{ $place->total ? round(2.5 + 5 * $place->total / $most, 1) : 2 }}" stroke-opacity="{{ $place->total ? 0.95 : 0.3 }}"
                                  d="M{{ $home[0] }} {{ $home[1] }}Q{{ ($x + $home[0]) / 2 }} {{ round(($y + $home[1]) / 2 - $lift) }} {{ $x }} {{ $y }}"/>
                            @if ($place->total)<circle r="6" fill="#fff" stroke="none" class="route-dot" style="--d: {{ $loop->index * 0.4 }}s; offset-path: path('M{{ $home[0] }} {{ $home[1] }}Q{{ ($x + $home[0]) / 2 }} {{ round(($y + $home[1]) / 2 - $lift) }} {{ $x }} {{ $y }}')"/>@endif
                        @endforeach
                    </svg>
                    <span class="map-pin bg-white" style="left: {{ $home[0] / 12.4 }}%; top: {{ $home[1] / 4.48 }}%"></span>
                    <span class="map-label map-label-below" style="left: {{ $home[0] / 12.4 }}%; top: {{ $home[1] / 4.48 }}%">Pakistan</span>
                    @foreach ($mapped as $place)
                        @php
                            [$x, $y] = $pins[$place->flag];
                        @endphp
                        <span class="map-pin bg-gold-soft" style="left: {{ $x / 12.4 }}%; top: {{ $y / 4.48 }}%"></span>
                        <span class="map-label {{ $labelSide[$place->flag] === 'below' ? 'map-label-below' : 'map-label-left' }}" style="left: {{ $x / 12.4 }}%; top: {{ $y / 4.48 }}%">
                            <span class="hidden sm:inline">{{ $place->name }}</span><span class="uppercase sm:hidden">{{ $place->flag }}</span>
                            <strong class="font-display text-gold-soft" data-count>{{ $place->total }}</strong><span class="sr-only"> leads</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <dl class="grid grid-cols-2 border-t border-white/15 lg:grid-cols-4">
            @foreach ($facts as [$label, $value, $note])
                <div class="flex flex-col-reverse justify-end border-white/15 px-6 py-4 even:border-l lg:border-l lg:px-8 lg:first:border-l-0">
                    <dt class="text-sm text-slate-300">{{ $label }}</dt>
                    <dd class="font-display text-2xl font-extrabold"><span data-count>{{ $value }}</span> @if ($note)<span class="text-sm font-semibold text-sky-soft">{{ $note }}</span>@endif</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- Pipeline as a journey: each stop opens the matching leads --}}
    <section class="panel mt-5 p-5 sm:p-6">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="panel-title">Client journey</h2>
            <p class="text-sm text-muted">Select a stop to see who is there</p>
        </div>
        <ol class="journey mt-5">
            @foreach ($statuses as $status)
                <li>
                    <a href="{{ route('admin.leads.index', ['status' => $status->value]) }}" class="journey-stop {{ ($by_status[$status->value] ?? 0) ? 'has-leads' : '' }}">
                        <span class="journey-dot" data-count>{{ $by_status[$status->value] ?? 0 }}</span>
                        <span class="text-sm font-medium">{{ ucfirst($status->value) }}</span>
                    </a>
                </li>
            @endforeach
        </ol>
    </section>

    <div class="mt-5 grid gap-5 xl:grid-cols-12">
        <section class="panel p-5 sm:p-6 xl:col-span-7">
            <div class="flex items-baseline justify-between gap-3">
                <h2 class="panel-title">Next consultations</h2>
                <a href="{{ route('admin.consultations.index') }}" class="row-link text-sm">All consultations</a>
            </div>
            <ul class="mt-3 divide-y divide-line">
                @forelse ($consultations as $slot)
                    <li class="flex items-center gap-4 py-3.5">
                        <div class="w-20 shrink-0">
                            <p class="font-display text-xl font-extrabold tabular-nums text-navy">{{ $slot->slot_at->format('H:i') }}</p>
                            <p class="text-xs text-muted">{{ $slot->slot_at->isToday() ? 'Today' : ($slot->slot_at->isTomorrow() ? 'Tomorrow' : $slot->slot_at->format('D j M')) }}</p>
                        </div>
                        <div class="min-w-0 flex-1 border-l-2 border-dashed border-line pl-4">
                            <a href="{{ route('admin.consultations.edit', $slot) }}" class="block truncate text-sm font-semibold text-navy hover:text-royal">{{ $slot->lead->name }}</a>
                            <p class="text-sm text-muted">{{ $slot->mode->value === 'office' ? 'At the office' : 'Online call' }}</p>
                        </div>
                        <span class="{{ $slot->status->value === 'confirmed' ? 'badge-emerald' : 'badge-amber' }}">{{ ucfirst($slot->status->value) }}</span>
                    </li>
                @empty
                    <li class="py-8 text-sm text-muted">No consultations booked. New bookings from the website appear here.</li>
                @endforelse
            </ul>
        </section>

        <section id="follow-ups" class="panel scroll-mt-20 p-5 sm:p-6 xl:col-span-5">
            <h2 class="panel-title">Follow-ups this week</h2>
            <ul class="mt-3 divide-y divide-line">
                @forelse ($followups as $note)
                    <li class="flex items-center gap-3 py-3">
                        <span class="avatar">{{ Str::upper(Str::substr($note->lead->name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.leads.show', $note->lead) }}" class="block truncate text-sm font-semibold text-navy hover:text-royal">{{ $note->lead->name }}</a>
                            @if ($note->follow_up_at->lt(today()))
                                <p class="text-sm font-medium text-rose-700">Overdue since {{ $note->follow_up_at->format('j M') }}</p>
                            @else
                                <p class="text-sm text-muted">Due {{ $note->follow_up_at->isToday() ? 'today' : $note->follow_up_at->format('D j M') }}</p>
                            @endif
                        </div>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $note->lead->phone) }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ $note->lead->name }}" title="WhatsApp"
                           class="grid h-11 w-11 shrink-0 place-items-center rounded-full text-emerald-700 transition hover:bg-emerald-50"><x-icon name="whatsapp" /></a>
                    </li>
                @empty
                    <li class="py-8 text-sm text-muted">Nothing due. Set a follow-up date on a lead note and it appears here.</li>
                @endforelse
            </ul>
        </section>

        <section class="panel p-5 sm:p-6 xl:col-span-7">
            <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                <h2 class="panel-title">New leads, last {{ $trend_days }} days</h2>
                <ul class="flex gap-4 text-sm text-muted">
                    @foreach ($bands as $key => [$label, $colour])
                        <li class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm" style="background: {{ $colour }}"></span>{{ $label }} <span class="font-semibold text-navy">{{ (int) $trend->sum($key) }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-6 flex gap-3" aria-hidden="true">
                <div class="flex h-44 flex-col justify-between text-right text-xs tabular-nums text-muted"><span class="-mt-2">{{ $peak }}</span><span>{{ $peak / 2 }}</span><span class="-mb-2">0</span></div>
                <div class="min-w-0 flex-1">
                    <div class="chart-grid flex h-44 items-end">
                        @for ($i = $trend_days - 1; $i >= 0; $i--)
                            @php
                                $day = today()->subDays($i);
                                $row = $trend[$day->toDateString()] ?? null;
                            @endphp
                            <div class="chart-col">
                                <div class="chart-tip {{ $i > 10 ? 'left-0' : ($i < 3 ? 'right-0' : 'left-1/2 -translate-x-1/2') }}">
                                    <p class="font-semibold">{{ $day->format('D j M') }}</p>
                                    @foreach ($bands as $key => [$label])
                                        <p>{{ $label }}: {{ (int) ($row->$key ?? 0) }}</p>
                                    @endforeach
                                </div>
                                @if ($row)
                                    <div class="chart-bar" style="height: {{ $row->total / $peak * 100 }}%; --d: {{ ($trend_days - $i) * 30 }}ms">
                                        @foreach ($bands as $key => [$label, $colour])
                                            @if ($row->$key > 0)
                                                <span style="flex: {{ (int) $row->$key }}; background: {{ $colour }}"></span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endfor
                    </div>
                    <div class="mt-2 flex text-center text-xs tabular-nums text-muted">
                        @for ($i = $trend_days - 1; $i >= 0; $i--)
                            <span class="flex-1 {{ $i % 2 ? 'invisible sm:visible' : '' }}">{{ today()->subDays($i)->format('j') }}</span>
                        @endfor
                    </div>
                </div>
            </div>
            <details class="mt-4 text-sm text-muted">
                <summary class="cursor-pointer font-medium hover:text-navy">Show as table</summary>
                <table class="mt-2 w-full text-left tabular-nums">
                    <thead><tr><th class="py-1 font-medium">Day</th>@foreach ($bands as [$label])<th class="py-1 font-medium">{{ $label }}</th>@endforeach</tr></thead>
                    <tbody>
                        @forelse ($trend as $row)
                            <tr class="border-t border-line"><td class="py-1.5">{{ \Illuminate\Support\Carbon::parse($row->day)->format('j M') }}</td><td>{{ $row->strong }}</td><td>{{ $row->possible }}</td><td>{{ $row->not_yet }}</td><td>{{ $row->unchecked }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="py-2">No new leads in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </details>
        </section>

        <section class="panel p-5 sm:p-6 xl:col-span-5">
            <div class="flex items-baseline justify-between gap-3"><h2 class="panel-title">What clients ask for</h2><a href="{{ route('admin.services.index') }}" class="row-link text-sm">Services</a></div>
            <ul class="mt-5 space-y-4">
                @forelse ($top_services as $service)
                    <li>
                        <a href="{{ route('admin.leads.index', ['service_id' => $service->id]) }}" class="group block">
                            <span class="flex items-center gap-2.5 text-sm"><x-icon :name="$service->icon" class="h-5 w-5 shrink-0 text-royal" /><span class="flex-1 truncate font-semibold text-navy group-hover:text-royal">{{ $service->name }}</span>@if ($service->packaged)<span class="text-muted">{{ $service->packaged }} with a package</span>@endif<span class="font-semibold tabular-nums text-navy" data-count>{{ $service->total }}</span></span>
                            <span class="mt-1.5 block h-2 rounded-full bg-ice"><span class="grow-x block h-2 rounded-full bg-royal" style="width: {{ $service->total / max(1, $top_services->max('total')) * 100 }}%"></span></span>
                        </a>
                    </li>
                @empty
                    <li class="text-sm text-muted">Add a service to see what clients ask for.</li>
                @endforelse
            </ul>
            <h3 class="panel-title mt-7 border-t border-line pt-5">Most requested programmes</h3>
            <ol class="mt-3 divide-y divide-line text-sm">
                @foreach ($top_programs as $program)
                    @continue(! $program->total)
                    <li class="flex justify-between gap-3 py-2.5"><span class="truncate text-ink">{{ $program->name }}</span><span class="font-semibold tabular-nums text-navy">{{ $program->total }}</span></li>
                @endforeach
            </ol>
        </section>

        <section class="panel p-5 sm:p-6 xl:col-span-7">
            <div class="flex items-baseline justify-between gap-3">
                <h2 class="panel-title">Cases in progress</h2>
                <a href="{{ route('admin.cases.index') }}" class="row-link text-sm">All cases</a>
            </div>
            <ul class="mt-3 divide-y divide-line">
                @forelse ($cases as $case)
                    <li class="grid gap-x-5 gap-y-2 py-4 sm:grid-cols-[1fr_15rem] sm:items-center">
                        <div class="min-w-0">
                            <a href="{{ route('admin.cases.show', $case) }}" class="block truncate text-sm font-semibold text-navy hover:text-royal">{{ $case->lead?->name ?? 'Client removed' }}</a>
                            <p class="truncate text-sm text-muted">{{ $case->case_code }}, {{ $case->program?->name ?? 'no program' }}</p>
                        </div>
                        <div>
                            <div class="flex gap-1" role="img" aria-label="Stage {{ $case->stages_done }} of {{ $case->stages_total }}">
                                @for ($i = 1; $i <= $case->stages_total; $i++)
                                    <span class="h-1.5 flex-1 rounded-full {{ $i <= $case->stages_done ? 'bg-royal' : 'bg-line' }}"></span>
                                @endfor
                            </div>
                            <p class="mt-1.5 text-sm text-muted">{{ $case->stage?->name ?? 'Stage not set' }}</p>
                        </div>
                    </li>
                @empty
                    <li class="py-8 text-sm text-muted">No open cases. <a href="{{ route('admin.cases.create') }}" class="row-link">Open a case</a></li>
                @endforelse
            </ul>
        </section>

        <section class="panel p-5 sm:p-6 xl:col-span-5">
            <div class="flex items-baseline justify-between gap-3">
                <h2 class="panel-title">Recent activity</h2>
                <a href="{{ route('admin.activity-logs.index') }}" class="row-link text-sm">Full log</a>
            </div>
            <ul class="mt-4 space-y-4">
                @forelse ($activity as $log)
                    <li class="flex gap-3 text-sm">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-gold"></span>
                        <p class="text-ink">
                            {{ $log->user?->name ?? 'System' }}
                            {{ $verbs[$log->action] ?? str_replace(['.', '_'], ' ', $log->action) }}
                            {{ $log->changes['case_code'] ?? '#' . $log->subject_id }}
                            <span class="block text-muted">{{ $log->created_at?->diffForHumans() }}</span>
                        </p>
                    </li>
                @empty
                    <li class="text-sm text-muted">Changes your team makes are listed here.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
