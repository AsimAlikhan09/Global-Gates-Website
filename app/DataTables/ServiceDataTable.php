<?php

namespace App\DataTables;

use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ServiceDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'services.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Service', 'name' => 'services.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Updated', 'name' => 'services.updated_at', 'value' => 'updated_at', 'type' => 'date'],
            ['title' => 'Address', 'name' => 'services.slug', 'value' => 'slug', 'type' => 'text'],
            ['title' => 'Packages', 'name' => 'packages_total', 'value' => 'packages_total', 'type' => 'number', 'searchable' => false],
            ['title' => 'Enquiries', 'name' => 'leads_total', 'value' => 'leads_total', 'type' => 'number', 'searchable' => false],
            ['title' => 'On website', 'name' => 'services.is_active', 'value' => 'is_active', 'type' => 'bool', 'searchable' => false],
            ['title' => 'Order', 'name' => 'services.sort_order', 'value' => 'sort_order', 'type' => 'number', 'searchable' => false],
            ['title' => '', 'name' => 'services.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.services.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return Service::query()
            ->select(['services.id', 'services.name', 'services.updated_at', 'services.slug', 'services.is_active', 'services.sort_order'])
            ->withCount(['packages as packages_total', 'leads as leads_total']);
    }
}
