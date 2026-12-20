<?php

namespace App\Services;

use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

class ServiceService
{
    /**
     * Active services with their active packages, for the website and every enquiry form.
     */
    public function catalogue(): Collection
    {
        return Service::query()
            ->active()
            ->ordered()
            ->select(['id', 'name', 'name_ur', 'slug', 'icon', 'scene', 'summary', 'summary_ur'])
            ->with(['packages' => function ($q) {
                $q->active()->select([
                    'id', 'service_id', 'name', 'name_ur', 'summary', 'summary_ur', 'features', 'features_ur',
                    'price', 'currency', 'duration', 'duration_ur', 'is_featured', 'sort_order',
                ]);
            }])
            ->get();
    }

    /**
     * One active service with its packages and visa programmes.
     */
    public function show(string $slug): Service
    {
        return Service::query()
            ->active()
            ->where('services.slug', $slug)
            ->with([
                'packages' => fn ($q) => $q->active(),
                'programs' => fn ($q) => $q->active()->select(['id', 'service_id', 'country_id', 'name', 'slug', 'code', 'summary', 'sort_order']),
                'programs.country:id,name,flag',
            ])
            ->firstOrFail();
    }

    /**
     * Every service and package, hidden ones included, for admin forms and filters.
     */
    public function options(): Collection
    {
        return Service::query()
            ->ordered()
            ->select(['id', 'name'])
            ->with('packages:id,service_id,name,sort_order')
            ->get();
    }

    public function create(ServiceRequest $request): Service
    {
        return Service::query()->create($request->validated());
    }

    public function update(ServiceRequest $request, Service $service): Service
    {
        $service->update($request->validated());

        return $service;
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }
}
