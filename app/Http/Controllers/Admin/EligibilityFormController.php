<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\EligibilityFormDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EligibilityFormRequest;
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

    public function store(EligibilityFormRequest $request): RedirectResponse
    {
        $this->forms->create($request);

        return ResponseHelper::redirect('admin.eligibility-forms.index', 'Form created.');
    }

    public function edit(EligibilityForm $eligibilityForm): View
    {
        return view('admin.eligibility-forms.edit', [
            'form' => $eligibilityForm->load('fields'),
            'answered' => $this->forms->isAnswered($eligibilityForm),
        ] + $this->forms->formOptions());
    }

    public function update(EligibilityFormRequest $request, EligibilityForm $eligibilityForm): RedirectResponse
    {
        $form = $this->forms->update($request, $eligibilityForm);

        return ResponseHelper::redirect('admin.eligibility-forms.index', $form->is($eligibilityForm)
            ? 'Form updated.'
            : 'Saved as version '.$form->version.'. Clients who already answered keep their old version.');
    }

    public function destroy(EligibilityForm $eligibilityForm): RedirectResponse
    {
        $this->forms->delete($eligibilityForm);

        return ResponseHelper::redirect('admin.eligibility-forms.index', 'Form deleted.');
    }
}
