@extends('layouts.admin')

@section('title', 'New case')

@section('content')
    <form method="POST" action="{{ route('admin.cases.store') }}" class="panel max-w-4xl p-5 sm:p-8">
        @csrf

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="space-y-4">
            <div>
                <label class="ctl-label">Lead</label>
                <select name="lead_id" required class="ctl">
                    <option value="">Select a lead</option>
                    @foreach ($leads as $lead)
                        <option value="{{ $lead->id }}" @selected(old('lead_id') == $lead->id)>
                            #{{ $lead->id }} — {{ $lead->name }} ({{ $lead->phone }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="ctl-label">Program</label>
                <select name="program_id" class="ctl">
                    <option value="">None</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="ctl-label">Starting stage</label>
                <select name="stage_id" class="ctl">
                    <option value="">Not set</option>
                    @foreach ($stages as $stage)
                        <option value="{{ $stage->id }}" @selected(old('stage_id') == $stage->id)>{{ $stage->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="ctl-label">Status</label>
                <select name="status" class="ctl">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', 'open') === $status->value)>{{ ucfirst(str_replace('_', ' ', $status->value)) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-5 flex gap-3">
            <button class="abtn abtn-primary">Open case</button>
            <a href="{{ route('admin.cases.index') }}" class="abtn abtn-quiet">Cancel</a>
        </div>
    </form>
@endsection
