<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\CaseDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCaseRequest;
use App\Http\Requests\Admin\UpdateCaseRequest;
use App\Models\CaseFile;
use App\Services\CaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaseController extends Controller
{
    public function __construct(private CaseService $cases) {}

    public function index(CaseDataTable $table): View
    {
        return view('admin.cases.index', ['headers' => $table->headers()] + $this->cases->filterOptions());
    }

    public function datatable(Request $request, CaseDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.cases.create', $this->cases->filterOptions());
    }

    public function store(StoreCaseRequest $request): RedirectResponse
    {
        $caseFile = $this->cases->create($request);

        return ResponseHelper::redirect('admin.cases.show', 'Case opened.', $caseFile);
    }

    public function show(CaseFile $case): View
    {
        return view('admin.cases.show', [
            'caseFile' => $this->cases->detail($case),
            'route' => $this->cases->route($case),
        ] + $this->cases->filterOptions());
    }

    public function update(UpdateCaseRequest $request, CaseFile $case): RedirectResponse
    {
        $this->cases->update($request, $case);

        return ResponseHelper::redirect('admin.cases.show', 'Case updated.', $case);
    }
}
