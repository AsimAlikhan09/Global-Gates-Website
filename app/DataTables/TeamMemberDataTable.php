<?php

namespace App\DataTables;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TeamMemberDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'team_members.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Name', 'name' => 'team_members.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Updated', 'name' => 'team_members.updated_at', 'value' => 'updated_at', 'type' => 'date'],
            ['title' => 'Role', 'name' => 'team_members.role', 'value' => 'role', 'type' => 'text'],
            ['title' => 'Order', 'name' => 'team_members.sort_order', 'value' => 'sort_order', 'type' => 'number', 'searchable' => false],
            ['title' => '', 'name' => 'team_members.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.team.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return TeamMember::query()
            ->select(['team_members.id', 'team_members.name', 'team_members.updated_at', 'team_members.role', 'team_members.sort_order']);
    }
}
