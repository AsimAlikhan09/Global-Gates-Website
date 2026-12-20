@extends('layouts.admin')

@section('title', $lead->name)

@php
    $at = (int) collect($statuses)->search($lead->status);
    $digits = preg_replace('/\D/', '', (string) $lead->phone);
    $questions = trans('site.fields_short');
    $options = trans('site.options');
@endphp

@section('banner')
    <x-admin.banner :title="$lead->name" :lead="$lead->program?->name ?? 'No programme chosen yet'" :scene="$lead->program?->country?->flag ?? 'pk'" :back="route('admin.leads.index')" back-label="Leads">
        <div class="flex items-center gap-6 rounded-2xl bg-white px-6 py-4">
            <div class="score-ring" style="--s: {{ (int) $lead->score }}" role="img" aria-label="Score {{ (int) $lead->score }} of 100"><span>{{ (int) $lead->score }}</span></div>
            <x-ui.stamp :band="$lead->band->value" size="sm" />
        </div>
        <x-slot:below>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener" class="btn-gold"><x-icon name="whatsapp" class="h-5 w-5" />WhatsApp</a>
                <a href="tel:+{{ $digits }}" class="btn-ghost-light"><x-icon name="phone" class="h-4 w-4" />{{ $lead->phone }}</a>
                @if ($lead->email)<a href="mailto:{{ $lead->email }}" class="btn-ghost-light"><x-icon name="mail" class="h-4 w-4" />{{ $lead->email }}</a>@endif
                @if ($lead->caseFile)<a href="{{ route('admin.cases.show', $lead->caseFile) }}" class="btn-ghost-light"><x-icon name="passport" class="h-4 w-4" />{{ $lead->caseFile->case_code }}</a>@endif
            </div>

            {{-- The pipeline as a flight: pressing a stop moves the client there --}}
            <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="flight-moves mt-8" aria-label="Move this client">
                @csrf
                @method('PATCH')
                <div class="flight flight-fixed" style="--p:{{ round($at / max(count($statuses) - 1, 1), 4) }}; --n:{{ max(count($statuses) - 1, 1) }}">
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
            <section class="panel p-5 sm:p-7">
                <h3 class="panel-title text-lg">Eligibility answers</h3>
                <dl class="mt-5 grid gap-x-10 sm:grid-cols-2">
                    @forelse (($lead->answers ?? []) as $key => $value)
                        <div class="flex min-h-[48px] items-center justify-between gap-4 border-b border-line py-2.5">
                            <dt class="text-sm text-muted">{{ $questions[$key] ?? Str::headline($key) }}</dt>
                            <dd class="text-right font-semibold text-navy">{{ is_array($value) ? implode(', ', $value) : ($options[$value] ?? $value) }}</dd>
                        </div>
                    @empty
                        <p class="text-muted">This client wrote or booked without taking the eligibility check.</p>
                    @endforelse
                </dl>
            </section>

            <section class="panel p-5 sm:p-7">
                <h3 class="panel-title text-lg">Notes</h3>
                <form method="POST" action="{{ route('admin.leads.notes.store', $lead) }}" class="mt-5">
                    @csrf
                    <textarea name="note" rows="3" required aria-label="Note" placeholder="What was said, and what happens next?" class="ctl">{{ old('note') }}</textarea>
                    <div class="mt-3 flex flex-wrap items-end gap-3">
                        <div class="w-full sm:w-52">
                            <label for="follow_up_at" class="ctl-label">Follow up on</label>
                            <input type="date" id="follow_up_at" name="follow_up_at" value="{{ old('follow_up_at') }}" class="ctl">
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
                                @if ($note->follow_up_at)<p class="mt-2 inline-flex items-center gap-1.5 text-sm font-medium {{ $note->follow_up_at->lt(today()) ? 'text-rose-700' : 'text-royal' }}"><x-icon name="calendar" class="h-4 w-4" />Follow up {{ $note->follow_up_at->format('j M Y') }}</p>@endif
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
                    <div>
                        <label class="ctl-label" for="assigned_to">Assigned to</label>
                        <select name="assigned_to" id="assigned_to" class="ctl">
                            <option value="">Unassigned</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected((int) old('assigned_to', $lead->assigned_to) === $user->id)>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="ctl-label" for="status">Status</label>
                        <select name="status" id="status" class="ctl">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected($lead->status === $status)>{{ ucfirst($status->value) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="ctl-label" for="source">Source</label>
                        <input type="text" name="source" id="source" maxlength="40" value="{{ old('source', $lead->source) }}" class="ctl">
                    </div>
                    <button class="abtn abtn-primary w-full">Save changes</button>
                </form>
            </section>
            <section class="panel overflow-hidden">
                <dl class="divide-y divide-line px-5 text-sm sm:px-7">
                    @foreach (['Lead number' => '#'.$lead->id, 'Arrived' => $lead->created_at?->format('j M Y, H:i'), 'Campaign' => $lead->utm_source ?? 'None'] as $label => $value)
                        <div class="flex justify-between gap-4 py-3.5"><dt class="text-muted">{{ $label }}</dt><dd class="text-right font-semibold text-navy">{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </section>
        </div>
    </div>
@endsection
