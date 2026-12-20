<?php

namespace App\DataTables;

use App\Models\Package;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PackageDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'packages.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Package', 'name' => 'packages.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Updated', 'name' => 'packages.updated_at', 'value' => 'updated_at', 'type' => 'date'],
            ['title' => 'Service', 'name' => 'services.name', 'value' => 'service_name', 'type' => 'text'],
            ['title' => 'Price', 'name' => 'packages.price', 'value' => 'price', 'type' => 'money', 'empty' => 'On request', 'searchable' => false],
            ['title' => 'Enquiries', 'name' => 'leads_total', 'value' => 'leads_total', 'type' => 'number', 'searchable' => false],
            ['title' => 'Recommended', 'name' => 'packages.is_featured', 'value' => 'is_featured', 'type' => 'bool', 'searchable' => false],
            ['title' => 'On website', 'name' => 'packages.is_active', 'value' => 'is_active', 'type' => 'bool', 'searchable' => false],
            ['title' => '', 'name' => 'packages.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.packages.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return Package::query()
            ->leftJoin('services', 'services.id', '=', 'packages.service_id')
            ->select([
                'packages.id', 'packages.name', 'packages.updated_at', 'packages.price', 'packages.currency',
                'packages.is_featured', 'packages.is_active', 'services.name as service_name',
            ])
            ->withCount('leads as leads_total')
            ->when($request->service_id, function ($q, $serviceId) {
                $q->where('packages.service_id', $serviceId);
            });
    }
}
