@extends('layouts.admin')

@section('title', $lead->name)

@php
    $at = $lead->status->step();
    $digits = preg_replace('/\D/', '', (string) $lead->phone);
    $questions = trans('site.fields_short');
    $options = trans('site.options');
    $about = $lead->package?->name ?? $lead->program?->name ?? $lead->service?->name;
@endphp

@section('banner')
    <x-admin.banner :title="$lead->name" :lead="$about ? 'Asked about '.$about : 'Has not chosen a service yet'" :scene="$lead->program?->country?->flag ?? $lead->service?->scene ?? 'pk'" :back="route('admin.leads.index')" back-label="Leads">
        @if ($lead->form_version)
            <div class="flex items-center gap-6 rounded-2xl bg-white px-6 py-4">
                <div class="score-ring" style="--s: {{ (int) $lead->score }}" role="img" aria-label="Score {{ (int) $lead->score }} of 100"><span data-count>{{ (int) $lead->score }}</span></div>
                <x-ui.stamp :band="$lead->band->value" size="sm" />
            </div>
        @endif
        <x-slot:below>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener" class="btn-gold"><x-icon name="whatsapp" class="h-5 w-5" />WhatsApp</a>
                <a href="tel:+{{ $digits }}" class="btn-ghost-light"><x-icon name="phone" class="h-4 w-4" />{{ $lead->phone }}</a>
                @if ($lead->email)<a href="mailto:{{ $lead->email }}" class="btn-ghost-light"><x-icon name="mail" class="h-4 w-4" />{{ $lead->email }}</a>@endif
                @if ($lead->caseFile)
                    <a href="{{ route('admin.cases.show', $lead->caseFile) }}" class="btn-ghost-light"><x-icon name="passport" class="h-4 w-4" />{{ $lead->caseFile->case_code }}</a>
                @else
                    <a href="{{ route('admin.cases.create', ['lead' => $lead->id]) }}" class="btn-ghost-light"><x-icon name="passport" class="h-4 w-4" />Open a case</a>
                @endif
            </div>

            {{-- The pipeline as a flight: pressing a stop moves the client there --}}
            <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="flight-moves mt-8" aria-label="Move this client">
                @csrf
                @method('PATCH')
                <div class="flight flight-fixed" style="--p:{{ round($at / 6, 4) }}; --n:6">
                    <div class="flight-track">
                        <span class="flight-done"></span>
                        @foreach ($statuses as $status)
                            <button name="status" value="{{ $status->value }}" @if ($loop->index === $at) aria-current="step" @endif title="Move to {{ $status->value }}"
                                    class="flight-stop {{ $loop->index < $at ? 'is-past' : ($loop->index === $at ? 'is-now' : '') }} {{ $loop->last ? 'is-last' : '' }}" style="--i:{{ $loop->index }}"
                                    aria-label="Move to {{ $status->value }}"><i></i><span class="flight-label">{{ ucfirst($status->value) }}</span></button>
                        @endforeach
                        <span class="flight-plane"><x-icon name="plane" class="h-6 w-6" /></span>
                    </div>
                </div>
                <p class="mt-2 text-sm text-slate-200">Now at <strong class="text-gold-soft">{{ ucfirst($lead->status->value) }}</strong>. Press a stop to move {{ $lead->name }} there.</p>
            </form>
        </x-slot:below>
    </x-admin.banner>
@endsection

@section('content')
    <div class="grid items-start gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            {{-- What the client wants, as a ticket --}}
            <section class="panel overflow-hidden">
                <div class="flex flex-wrap items-baseline justify-between gap-3 p-5 sm:px-7 sm:pt-7">
                    <h3 class="panel-title text-lg">What they asked for</h3>
                    <a href="{{ route('admin.leads.edit', $lead) }}" class="row-link text-sm">Change</a>
                </div>
                <dl class="grid gap-px border-t border-line bg-line sm:grid-cols-3">
                    <div class="bg-white p-5 sm:px-7"><dt class="text-sm text-muted">Service</dt><dd class="mt-1 font-display text-lg font-bold text-navy">{{ $lead->service?->name ?? 'Not chosen' }}</dd></div>
                    <div class="bg-white p-5"><dt class="text-sm text-muted">Package</dt><dd class="mt-1 font-display text-lg font-bold text-navy">{{ $lead->package?->name ?? 'Not chosen' }}@if ($lead->package?->priceLabel())<span class="block font-body text-sm font-medium text-muted">{{ $lead->package->priceLabel() }}</span>@endif</dd></div>
                    <div class="bg-white p-5"><dt class="text-sm text-muted">Visa programme</dt><dd class="mt-1 font-display text-lg font-bold text-navy">{{ $lead->program?->name ?? 'Not chosen' }}</dd></div>
                </dl>
                @if ($lead->answers['message'] ?? null)
                    <blockquote class="whitespace-pre-line break-words border-t-2 border-dashed border-line p-5 leading-relaxed sm:px-7">{{ $lead->answers['message'] }}</blockquote>
                @endif
            </section>

            @if ($lead->form_version)
                <section class="panel p-5 sm:p-7">
                    <h3 class="panel-title text-lg">Eligibility answers</h3>
                    <dl class="mt-5 grid gap-x-10 sm:grid-cols-2">
                        @foreach (($lead->answers ?? []) as $key => $value)
                            @continue($key === 'message')
                            <div class="flex min-h-[48px] items-center justify-between gap-4 border-b border-line py-2.5">
                                <dt class="text-sm text-muted">{{ $questions[$key] ?? Str::headline($key) }}</dt>
                                <dd class="text-right font-semibold text-navy">{{ is_array($value) ? implode(', ', $value) : ($options[$value] ?? $value) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif

            <section class="panel p-5 sm:p-7">
                <h3 class="panel-title text-lg">Notes</h3>
                <form method="POST" action="{{ route('admin.leads.notes.store', $lead) }}" class="mt-5">
                    @csrf
                    <textarea name="note" rows="3" required aria-label="Note" placeholder="What was said, and what happens next?" class="ctl">{{ old('note') }}</textarea>
                    <div class="mt-3 flex flex-wrap items-end gap-3">
                        <div class="w-full sm:w-52">
                            <label for="follow_up_at" class="ctl-label">Follow up on</label>
                            <input type="date" id="follow_up_at" name="follow_up_at" min="{{ today()->toDateString() }}" value="{{ old('follow_up_at') }}" class="ctl">
                        </div>
                        <button class="abtn abtn-primary">Add note</button>
                    </div>
                    @if ($errors->any())<p role="alert" class="mt-2 text-sm font-medium text-rose-700">{{ $errors->first() }}</p>@endif
                </form>
                <ol class="log mt-7">
                    @forelse ($lead->notes as $note)
                        <li>
                            <span class="avatar">{{ Str::upper(Str::substr($note->user?->name ?? 'S', 0, 1)) }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-muted"><span class="font-semibold text-navy">{{ $note->user?->name ?? 'System' }}</span>, {{ $note->created_at?->diffForHumans() }}</p>
                                <p class="mt-1 whitespace-pre-line break-words">{{ $note->note }}</p>
                                @if ($note->completed_at)
                                    <p class="mt-2 inline-flex items-center gap-1.5 text-sm font-medium text-emerald-700"><x-icon name="check" class="h-4 w-4" />Followed up {{ $note->completed_at->format('j M Y') }}</p>
                                @elseif ($note->follow_up_at)
                                    <form method="POST" action="{{ route('admin.leads.notes.done', [$lead, $note]) }}" class="mt-1 flex flex-wrap items-center gap-x-4">
                                        @csrf
                                        @method('PATCH')
                                        <p class="inline-flex items-center gap-1.5 text-sm font-medium {{ $note->follow_up_at->lt(today()) ? 'text-rose-700' : 'text-royal' }}"><x-icon name="calendar" class="h-4 w-4" />Follow up {{ $note->follow_up_at->format('j M Y') }}</p>
                                        <button class="row-link min-h-[40px] text-sm">Mark as done</button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="text-muted">No notes yet. Add one after your first call.</li>
                    @endforelse
                </ol>
            </section>
        </div>

        <div class="space-y-5">
            <section class="panel p-5 sm:p-7">
                <h3 class="panel-title text-lg">Who looks after this client</h3>
                <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')
                    <select name="assigned_to" aria-label="Assigned to" class="ctl">
                        <option value="">Unassigned</option>
                        @foreach ($users as $user)<option value="{{ $user->id }}" @selected((int) old('assigned_to', $lead->assigned_to) === $user->id)>{{ $user->name }}</option>@endforeach
                    </select>
                    <button class="abtn abtn-primary w-full">Save</button>
                </form>
            </section>

            @if ($lead->consultations->isNotEmpty())
                <section class="panel p-5 sm:p-7">
                    <h3 class="panel-title text-lg">Consultations</h3>
                    <ul class="mt-3 divide-y divide-line text-sm">
                        @foreach ($lead->consultations as $slot)
                            <li class="flex items-center justify-between gap-3 py-3"><a href="{{ route('admin.consultations.edit', $slot) }}" class="font-semibold text-navy hover:text-royal">{{ $slot->slot_at->format('j M Y, H:i') }}</a><span class="text-muted">{{ ucfirst($slot->status->value) }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($sameClient->isNotEmpty())
                <section class="panel p-5 sm:p-7">
                    <h3 class="panel-title text-lg">Other enquiries from this number</h3>
                    <ul class="mt-3 divide-y divide-line text-sm">
                        @foreach ($sameClient as $other)
                            <li class="py-3"><a href="{{ route('admin.leads.show', $other) }}" class="font-semibold text-navy hover:text-royal">{{ $other->service_name ?? $other->name }}</a><p class="text-muted">{{ $other->created_at->format('j M Y') }}, {{ $other->status->value }}</p></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section class="panel overflow-hidden">
                <dl class="divide-y divide-line px-5 text-sm sm:px-7">
                    <div class="flex justify-between gap-4 py-3.5"><dt class="text-muted">Lead number</dt><dd class="text-right font-semibold text-navy">#{{ $lead->id }}</dd></div>
                    <div class="flex justify-between gap-4 py-3.5"><dt class="text-muted">Arrived</dt><dd class="text-right font-semibold text-navy">{{ $lead->created_at?->format('j M Y, H:i') }}</dd></div>
                    <div class="flex justify-between gap-4 py-3.5"><dt class="text-muted">Came from</dt><dd class="text-right font-semibold text-navy">{{ $sources[$lead->source] ?? $lead->source ?? 'Unknown' }}</dd></div>
                    <div class="flex justify-between gap-4 py-3.5"><dt class="text-muted">Campaign</dt><dd class="min-w-0 break-words text-right font-semibold text-navy">{{ $lead->utm_campaign ?? $lead->utm_source ?? 'None' }}</dd></div>
                </dl>
            </section>

            @if ($history->isNotEmpty())
                <section class="panel p-5 sm:p-7">
                    <h3 class="panel-title text-lg">History</h3>
                    <ul class="mt-3 space-y-3 text-sm">
                        @foreach ($history as $entry)
                            <li>
                                <p class="text-ink">{{ $entry->user_name ?? 'System' }}
                                    @if ($entry->action === 'lead.created') added this lead
                                    @elseif (($entry->changes['from'] ?? null) && $entry->changes['from'] !== $entry->changes['status']) moved it from {{ $entry->changes['from'] }} to {{ $entry->changes['status'] }}
                                    @else updated the details @endif
                                </p>
                                <p class="text-muted">{{ $entry->created_at?->diffForHumans() }}</p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
@endsection
