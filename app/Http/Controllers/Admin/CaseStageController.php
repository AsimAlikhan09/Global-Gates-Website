<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\CaseStageDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCaseStageRequest;
use App\Http\Requests\Admin\UpdateCaseStageRequest;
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

    public function store(StoreCaseStageRequest $request): RedirectResponse
    {
        $this->stages->create($request);

        return redirect()->route('admin.case-stages.index')->with('status', 'Stage created.');
    }

    public function edit(CaseStage $caseStage): View
    {
        return view('admin.case-stages.edit', ['stage' => $caseStage] + $this->stages->filterOptions());
    }

    public function update(UpdateCaseStageRequest $request, CaseStage $caseStage): RedirectResponse
    {
        $this->stages->update($request, $caseStage);

        return redirect()->route('admin.case-stages.index')->with('status', 'Stage updated.');
    }

    public function destroy(CaseStage $caseStage): RedirectResponse
    {
        $this->stages->delete($caseStage);

        return redirect()->route('admin.case-stages.index')->with('status', 'Stage deleted.');
    }
}
