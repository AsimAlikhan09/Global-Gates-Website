<div class="grid gap-4 sm:grid-cols-2">
    <x-admin.field name="name" label="Full name" :value="$lead?->name" required maxlength="120" />
    <x-admin.field name="phone" label="Phone or WhatsApp" type="tel" :value="$lead?->phone" required maxlength="32" placeholder="+92 300 1234567" />
    <x-admin.field name="email" label="Email" type="email" :value="$lead?->email" maxlength="150" />
    <x-admin.field name="source" label="Came from" required>
        @foreach ($sources as $value => $label)<option value="{{ $value }}" @selected(old('source', $lead?->source ?? 'phone') === $value)>{{ $label }}</option>@endforeach
    </x-admin.field>
    <x-admin.interest :services="$services" :lead="$lead" />
    <x-admin.field name="program_id" label="Visa programme">
        <option value="">Not decided</option>
        @foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) old('program_id', $lead?->program_id) === $program->id)>{{ $program->name }}</option>@endforeach
    </x-admin.field>
    <x-admin.field name="status" label="Status" required>
        @foreach ($statuses as $status)<option value="{{ $status->value }}" @selected(old('status', $lead?->status->value ?? 'new') === $status->value)>{{ ucfirst($status->value) }}</option>@endforeach
    </x-admin.field>
    <x-admin.field name="assigned_to" label="Assigned to">
        <option value="">Unassigned</option>
        @foreach ($users as $user)<option value="{{ $user->id }}" @selected((int) old('assigned_to', $lead ? $lead->assigned_to : auth()->id()) === $user->id)>{{ $user->name }}</option>@endforeach
    </x-admin.field>
    @unless ($lead)<x-admin.field name="message" label="What they asked" rows="4" maxlength="2000" wide />@endunless
</div>
