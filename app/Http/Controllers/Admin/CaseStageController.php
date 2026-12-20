<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\CaseStageDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CaseStageRequest;
use App\Models\CaseStage;
use App\Services\CaseStageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaseStageController extends Controller
{
    public function __construct(private CaseStageService $stages) {}

    public function index(CaseStageDataTable $table): View
    {
        return view('admin.case-stages.index', ['headers' => $table->headers()] + $this->stages->filterOptions());
    }

    public function datatable(Request $request, CaseStageDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.case-stages.create', $this->stages->filterOptions());
    }

    public function store(CaseStageRequest $request): RedirectResponse
    {
        $this->stages->create($request);

        return ResponseHelper::redirect('admin.case-stages.index', 'Stage created.');
    }

    public function edit(CaseStage $caseStage): View
    {
        return view('admin.case-stages.edit', ['stage' => $caseStage] + $this->stages->filterOptions());
    }

    public function update(CaseStageRequest $request, CaseStage $caseStage): RedirectResponse
    {
        $this->stages->update($request, $caseStage);

        return ResponseHelper::redirect('admin.case-stages.index', 'Stage updated.');
    }

    public function destroy(CaseStage $caseStage): RedirectResponse
    {
        $this->stages->delete($caseStage);

        return ResponseHelper::redirect('admin.case-stages.index', 'Stage deleted.');
    }
}
