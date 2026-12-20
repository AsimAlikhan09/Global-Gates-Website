@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Name</label>
        <input type="text" name="name" value="{{ old('name', $user?->name) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Email</label>
        <input type="email" name="email" value="{{ old('email', $user?->email) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Password</label>
        <input type="password" name="password" autocomplete="new-password" {{ $user ? '' : 'required' }}
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @if ($user)
            <p class="mt-1 text-xs text-slate-500">Leave blank to keep current</p>
        @endif
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Confirm password</label>
        <input type="password" name="password_confirmation" autocomplete="new-password"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-600">Role</label>
        <select name="role" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach (['owner', 'manager', 'staff'] as $role)
                <option value="{{ $role }}" @selected(old('role', $user?->role) === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
    </div>
</div>
