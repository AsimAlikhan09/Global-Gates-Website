<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class UserDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'users.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Name', 'name' => 'users.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'users.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Email', 'name' => 'users.email', 'value' => 'email', 'type' => 'text'],
            ['title' => 'Role', 'name' => 'users.role', 'value' => 'role', 'type' => 'text'],
            ['title' => 'Last login', 'name' => 'users.last_login_at', 'value' => 'last_login_at', 'type' => 'date'],
            ['title' => '', 'name' => 'users.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.users.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return User::query()
            ->select(['users.id', 'users.name', 'users.created_at', 'users.email', 'users.role', 'users.last_login_at'])
            ->when($request->role, function ($q, $role) {
                $q->where('users.role', $role);
            });
    }
}
