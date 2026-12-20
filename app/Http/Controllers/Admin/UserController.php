<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\UserDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private UserService $users) {}

    public function index(UserDataTable $table): View
    {
        return view('admin.users.index', ['headers' => $table->headers()]);
    }

    public function datatable(Request $request, UserDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->users->create($request);

        return ResponseHelper::redirect('admin.users.index', 'User created.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->users->update($request, $user);

        return ResponseHelper::redirect('admin.users.index', 'User updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->users->delete($user);

        return ResponseHelper::redirect('admin.users.index', 'User deleted.');
    }
}
