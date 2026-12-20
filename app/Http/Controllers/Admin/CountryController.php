<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\CountryDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCountryRequest;
use App\Http\Requests\Admin\UpdateCountryRequest;
use App\Models\Country;
use App\Services\CountryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function __construct(private CountryService $countries) {}

    public function index(CountryDataTable $table): View
    {
        return view('admin.countries.index', ['headers' => $table->headers()]);
    }

    public function datatable(Request $request, CountryDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.countries.create');
    }

    public function store(StoreCountryRequest $request): RedirectResponse
    {
        $this->countries->create($request);

        return redirect()->route('admin.countries.index')->with('status', 'Country created.');
    }

    public function edit(Country $country): View
    {
        return view('admin.countries.edit', ['country' => $country]);
    }

    public function update(UpdateCountryRequest $request, Country $country): RedirectResponse
    {
        $this->countries->update($request, $country);

        return redirect()->route('admin.countries.index')->with('status', 'Country updated.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        $this->countries->delete($country);

        return redirect()->route('admin.countries.index')->with('status', 'Country deleted.');
    }
}
