<?php

namespace App\Services;

use App\Http\Requests\Admin\PackageRequest;
use App\Models\Package;
use App\Models\Service;

class PackageService
{
    /**
     * Service choices for the form and the table filter.
     *
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        return ['services' => Service::query()->ordered()->get(['id', 'name'])];
    }

    public function create(PackageRequest $request): Package
    {
        return Package::query()->create($request->validated());
    }

    public function update(PackageRequest $request, Package $package): Package
    {
        $package->update($request->validated());

        return $package;
    }

    public function delete(Package $package): void
    {
        $package->delete();
    }
}
