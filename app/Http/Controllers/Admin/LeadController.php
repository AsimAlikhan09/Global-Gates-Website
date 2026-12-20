<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\LeadDataTable;
use App\Enums\LeadBand;
use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLeadNoteRequest;
use App\Http\Requests\Admin\UpdateLeadRequest;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function __construct(private LeadService $leads) {}

    public function index(LeadDataTable $table): View
    {
        return view('admin.leads.index', [
            'headers' => $table->headers(),
            'statuses' => LeadStatus::cases(),
            'bands' => LeadBand::cases(),
        ] + $this->leads->filterOptions());
    }

    public function datatable(Request $request, LeadDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function show(Lead $lead): View
    {
        return view('admin.leads.show', [
            'lead' => $this->leads->detail($lead),
            'statuses' => LeadStatus::cases(),
        ] + $this->leads->filterOptions());
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $this->leads->update($request, $lead);

        return back()->with('status', 'Lead updated.');
    }

    public function storeNote(StoreLeadNoteRequest $request, Lead $lead): RedirectResponse
    {
        $this->leads->addNote($request, $lead);

        return back()->with('status', 'Note added.');
    }
}
