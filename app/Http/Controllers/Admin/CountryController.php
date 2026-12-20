<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\CountryDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CountryRequest;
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

    public function store(CountryRequest $request): RedirectResponse
    {
        $this->countries->create($request);

        return ResponseHelper::redirect('admin.countries.index', 'Country created.');
    }

    public function edit(Country $country): View
    {
        return view('admin.countries.edit', ['country' => $country]);
    }

    public function update(CountryRequest $request, Country $country): RedirectResponse
    {
        $this->countries->update($request, $country);

        return ResponseHelper::redirect('admin.countries.index', 'Country updated.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        $this->countries->delete($country);

        return ResponseHelper::redirect('admin.countries.index', 'Country deleted.');
    }
}
