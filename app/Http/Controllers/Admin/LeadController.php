<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\LeadDataTable;
use App\Enums\LeadBand;
use App\Enums\LeadStatus;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLeadNoteRequest;
use App\Http\Requests\Admin\StoreLeadRequest;
use App\Http\Requests\Admin\UpdateLeadRequest;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Services\LeadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function __construct(private LeadService $leads) {}

    public function index(LeadDataTable $table): View
    {
        return view('admin.leads.index', [
            'headers' => $table->headers(),
            'statuses' => LeadStatus::cases(),
            'bands' => LeadBand::cases(),
            'counts' => $this->leads->counts(),
        ] + $this->leads->filterOptions());
    }

    public function datatable(Request $request, LeadDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function export(Request $request, LeadDataTable $table): StreamedResponse
    {
        return $this->leads->export($request, $table);
    }

    public function create(): View
    {
        return view('admin.leads.create', ['statuses' => LeadStatus::cases()] + $this->leads->filterOptions());
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        return ResponseHelper::redirect('admin.leads.show', 'Lead added.', $this->leads->create($request));
    }

    public function show(Lead $lead): View
    {
        return view('admin.leads.show', [
            'lead' => $this->leads->detail($lead),
            'sameClient' => $this->leads->sameClient($lead),
            'history' => $this->leads->history($lead),
            'statuses' => LeadStatus::cases(),
        ] + $this->leads->filterOptions());
    }

    public function edit(Lead $lead): View
    {
        return view('admin.leads.edit', ['lead' => $lead, 'statuses' => LeadStatus::cases()] + $this->leads->filterOptions());
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $this->leads->update($request, $lead);

        return ResponseHelper::redirect('admin.leads.show', 'Lead updated.', $lead);
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $this->leads->archive($lead);

        return ResponseHelper::redirect('admin.leads.index', 'Lead archived.');
    }

    public function storeNote(StoreLeadNoteRequest $request, Lead $lead): RedirectResponse
    {
        $this->leads->addNote($request, $lead);

        return ResponseHelper::back('Note added.');
    }

    public function completeNote(Lead $lead, LeadNote $note): RedirectResponse
    {
        $this->leads->completeNote($note);

        return ResponseHelper::back('Follow-up with '.$lead->name.' done.');
    }
}
