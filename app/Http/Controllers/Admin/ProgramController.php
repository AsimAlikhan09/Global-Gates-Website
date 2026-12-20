<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\ProgramDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramRequest;
use App\Models\Program;
use App\Services\ProgramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function __construct(private ProgramService $programs) {}

    public function index(ProgramDataTable $table): View
    {
        return view('admin.programs.index', ['headers' => $table->headers()]);
    }

    public function datatable(Request $request, ProgramDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.programs.create', $this->programs->formOptions());
    }

    public function store(ProgramRequest $request): RedirectResponse
    {
        $this->programs->create($request);

        return ResponseHelper::redirect('admin.programs.index', 'Program created.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.edit', ['program' => $program] + $this->programs->formOptions());
    }

    public function update(ProgramRequest $request, Program $program): RedirectResponse
    {
        $this->programs->update($request, $program);

        return ResponseHelper::redirect('admin.programs.index', 'Program updated.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->programs->delete($program);

        return ResponseHelper::redirect('admin.programs.index', 'Program deleted.');
    }
}
