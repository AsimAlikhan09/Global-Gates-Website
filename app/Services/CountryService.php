<?php

namespace App\Services;

use App\Http\Requests\Admin\StoreCountryRequest;
use App\Http\Requests\Admin\UpdateCountryRequest;
use App\Models\Country;
use App\Support\ContentCache;
use Illuminate\Database\Eloquent\Collection;

class CountryService
{
    /**
     * Every active country with its active programs, loaded once per request.
     * Feeds the site navigation, the home page check-in and the programme board.
     */
    public function destinations(): Collection
    {
        return once(fn () => Country::query()
            ->active()
            ->select(['id', 'name', 'slug', 'flag', 'summary', 'sort_order'])
            ->with(['programs' => function ($query) {
                $query->active()->select(['id', 'country_id', 'name', 'slug', 'code', 'summary', 'sort_order']);
            }])
            ->ordered()
            ->get());
    }

    /**
     * Load a country with its active programs for the detail page.
     */
    public function show(Country $country): Country
    {
        return $country->load([
            'programs' => function ($query) {
                $query->active()->select(['id', 'country_id', 'name', 'slug', 'code', 'summary', 'sort_order']);
            },
        ]);
    }

    public function create(StoreCountryRequest $request): Country
    {
        ContentCache::flush();

        return Country::query()->create($request->validated());
    }

    public function update(UpdateCountryRequest $request, Country $country): Country
    {
        $country->update($request->validated());
        ContentCache::flush();

        return $country;
    }

    public function delete(Country $country): void
    {
        $country->delete();
        ContentCache::flush();
    }
}
