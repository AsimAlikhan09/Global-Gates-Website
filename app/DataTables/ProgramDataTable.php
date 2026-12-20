<?php

namespace App\DataTables;

use App\Models\Program;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProgramDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'programs.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Name', 'name' => 'programs.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'programs.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Country', 'name' => 'countries.name', 'value' => 'country_name', 'type' => 'text'],
            ['title' => 'Code', 'name' => 'programs.code', 'value' => 'code', 'type' => 'text'],
            ['title' => 'Active', 'name' => 'programs.is_active', 'value' => 'is_active', 'type' => 'bool'],
            ['title' => 'Sort', 'name' => 'programs.sort_order', 'value' => 'sort_order', 'type' => 'number'],
            ['title' => '', 'name' => 'programs.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.programs.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return Program::query()
            ->leftJoin('countries', 'countries.id', '=', 'programs.country_id')
            ->select(['programs.id', 'programs.name', 'programs.created_at', 'programs.code', 'programs.is_active', 'programs.sort_order', 'countries.name as country_name'])
            ->when($request->country_id, function ($q, $countryId) {
                $q->where('programs.country_id', $countryId);
            })
            ->when($request->active, function ($q, $active) {
                $q->where('programs.is_active', $active === 'yes');
            });
    }
}
