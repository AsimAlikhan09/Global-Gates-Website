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

        return User::query()->create($request->validated());
    }

    public function update(UpdateUserRequest $request, User $user): User
    {
        $user->update($request->validated());

        return $user;
    }

    public function delete(User $user): void
    {
        if ($user->id === auth()->id()) {
            throw ValidationException::withMessages(['email' => 'You cannot delete your own account.']);
        }

        $user->delete();
    }
}
