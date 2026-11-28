<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\EligibilityFormDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEligibilityFormRequest;
use App\Http\Requests\Admin\UpdateEligibilityFormRequest;
use App\Models\EligibilityForm;
use App\Services\EligibilityFormService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EligibilityFormController extends Controller
{
    public function __construct(private EligibilityFormService $forms) {}

    public function index(EligibilityFormDataTable $table): View
    {
        return view('admin.eligibility-forms.index', ['headers' => $table->headers()]);
    }

    public function datatable(Request $request, EligibilityFormDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.eligibility-forms.create', $this->forms->formOptions());
    }

    public function store(StoreEligibilityFormRequest $request): RedirectResponse
    {
        $this->forms->create($request);

        return redirect()->route('admin.eligibility-forms.index')->with('status', 'Form created.');
    }

    public function edit(EligibilityForm $eligibilityForm): View
    {
        return view('admin.eligibility-forms.edit', ['form' => $eligibilityForm] + $this->forms->formOptions());
    }

    public function update(UpdateEligibilityFormRequest $request, EligibilityForm $eligibilityForm): RedirectResponse
    {
        $this->forms->update($request, $eligibilityForm);

        return redirect()->route('admin.eligibility-forms.index')->with('status', 'Form updated.');
    }

    public function destroy(EligibilityForm $eligibilityForm): RedirectResponse
    {
        $this->forms->delete($eligibilityForm);

        return redirect()->route('admin.eligibility-forms.index')->with('status', 'Form deleted.');
    }
}
