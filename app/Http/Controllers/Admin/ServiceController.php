<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ServiceDataTable;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use App\Services\ServiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private ServiceService $services) {}

    public function index(ServiceDataTable $table): View
    {
        return view('admin.services.index', ['headers' => $table->headers()]);
    }

    public function datatable(Request $request, ServiceDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $this->services->create($request);

        return ResponseHelper::redirect('admin.services.index', 'Service added.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', ['service' => $service]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $this->services->update($request, $service);

        return ResponseHelper::redirect('admin.services.index', 'Service saved.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->services->delete($service);

        return ResponseHelper::redirect('admin.services.index', 'Service deleted.');
    }
}
