<?php

namespace App\DataTables;

use App\Models\Country;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CountryDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'countries.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Name', 'name' => 'countries.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'countries.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Slug', 'name' => 'countries.slug', 'value' => 'slug', 'type' => 'text'],
            ['title' => 'Active', 'name' => 'countries.is_active', 'value' => 'is_active', 'type' => 'bool'],
            ['title' => 'Sort', 'name' => 'countries.sort_order', 'value' => 'sort_order', 'type' => 'number'],
            ['title' => '', 'name' => 'countries.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.countries.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return Country::query()
            ->select(['countries.id', 'countries.name', 'countries.created_at', 'countries.slug', 'countries.is_active', 'countries.sort_order'])
            ->when($request->active, function ($q, $active) {
                $q->where('countries.is_active', $active === 'yes');
            });
    }
}
