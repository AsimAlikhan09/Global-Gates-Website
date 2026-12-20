<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\PackageDataTable;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PackageRequest;
use App\Models\Package;
use App\Services\PackageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function __construct(private PackageService $packages) {}

    public function index(PackageDataTable $table): View
    {
        return view('admin.packages.index', ['headers' => $table->headers()] + $this->packages->formOptions());
    }

    public function datatable(Request $request, PackageDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.packages.create', $this->packages->formOptions());
    }

    public function store(PackageRequest $request): RedirectResponse
    {
        $this->packages->create($request);

        return ResponseHelper::redirect('admin.packages.index', 'Package added.');
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.edit', ['package' => $package] + $this->packages->formOptions());
    }

    public function update(PackageRequest $request, Package $package): RedirectResponse
    {
        $this->packages->update($request, $package);

        return ResponseHelper::redirect('admin.packages.index', 'Package saved.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $this->packages->delete($package);

        return ResponseHelper::redirect('admin.packages.index', 'Package deleted.');
    }
}
