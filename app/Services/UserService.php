<?php

namespace App\Services;

use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function create(StoreUserRequest $request): User
    {
        if (User::query()->count() >= User::MAX_ADMINS) {
            throw ValidationException::withMessages(['email' => 'The admin user limit has been reached.']);
        }

        if ($request->validated('role') === 'owner' && ! $request->user()->isOwner()) {
            throw ValidationException::withMessages(['role' => 'Only an owner can add another owner.']);
        }

        return User::query()->create($request->validated());
    }

    public function update(UpdateUserRequest $request, User $user): User
    {
        $this->guardOwner($request->user(), $user, $request->validated('role'));

        // An empty password field means "keep the current one".
        $user->update($request->safe()->except($request->filled('password') ? [] : ['password']));

        return $user;
    }

    public function delete(User $user): void
    {
        if ($user->id === auth()->id()) {
            throw ValidationException::withMessages(['email' => 'You cannot delete your own account.']);
        }

        $this->guardOwner(auth()->user(), $user);

        $user->delete();
    }

    /**
     * Managers cannot change an owner or make themselves one, and the office always keeps one owner.
     */
    private function guardOwner(User $editor, User $user, ?string $role = null): void
    {
        if (! $editor->isOwner() && ($user->isOwner() || $role === 'owner')) {
            throw ValidationException::withMessages(['role' => 'Only an owner can change an owner account.']);
        }

        if ($user->isOwner() && $role !== 'owner' && User::query()->where('role', 'owner')->count() === 1) {
            throw ValidationException::withMessages(['role' => 'This is the only owner. Make someone else an owner first.']);
        }
    }
}
