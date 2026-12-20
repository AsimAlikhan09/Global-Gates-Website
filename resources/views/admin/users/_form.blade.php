@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="ctl-label">Name</label>
        <input type="text" name="name" value="{{ old('name', $user?->name) }}" required
               class="ctl">
    </div>
    <div>
        <label class="ctl-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $user?->email) }}" required
               class="ctl">
    </div>
    <div>
        <label class="ctl-label">Password</label>
        <input type="password" name="password" autocomplete="new-password" {{ $user ? '' : 'required' }}
               class="ctl">
        @if ($user)
            <p class="mt-1 text-xs text-slate-500">Leave blank to keep current</p>
        @endif
    </div>
    <div>
        <label class="ctl-label">Confirm password</label>
        <input type="password" name="password_confirmation" autocomplete="new-password"
               class="ctl">
    </div>
    <div>
        <label class="ctl-label">Role</label>
        <select name="role" required class="ctl">
            @foreach (['owner', 'manager', 'staff'] as $role)
                <option value="{{ $role }}" @selected(old('role', $user?->role) === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
    </div>
</div>
