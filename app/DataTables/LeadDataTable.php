<?php

namespace App\DataTables;

use App\Enums\LeadSource;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class LeadDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'leads.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Client', 'name' => 'leads.name', 'value' => 'name', 'type' => 'text', 'sub' => 'phone'],
            ['title' => 'Arrived', 'name' => 'leads.created_at', 'value' => 'created_at', 'type' => 'date', 'sub' => 'source', 'map' => LeadSource::LABELS, 'searchable' => false],
            ['title' => 'Service', 'name' => 'services.name', 'value' => 'service_name', 'type' => 'text', 'sub' => 'package_name'],
            ['title' => 'Package', 'name' => 'packages.name', 'value' => 'package_name', 'type' => 'hidden'],
            ['title' => 'Programme', 'name' => 'programs.name', 'value' => 'program_name', 'type' => 'text'],
            ['title' => 'Score', 'name' => 'leads.score', 'value' => 'score', 'type' => 'number', 'searchable' => false],
            ['title' => 'Band', 'name' => 'leads.band', 'value' => 'band', 'type' => 'map',
                'map' => ['strong' => 'Strong', 'possible' => 'Possible', 'not_yet' => 'Not yet'],
                'class' => ['strong' => 'bg-emerald-100 text-emerald-700', 'possible' => 'bg-amber-100 text-amber-700', 'not_yet' => 'bg-slate-200 text-slate-600'],
            ],
            ['title' => 'Status', 'name' => 'leads.status', 'value' => 'status', 'type' => 'map',
                'map' => ['new' => 'New', 'contacted' => 'Contacted', 'consultation' => 'Consultation', 'documents' => 'Documents', 'submitted' => 'Submitted', 'decision' => 'Decision', 'closed' => 'Closed'],
                'class' => ['new' => 'bg-blue-100 text-blue-800', 'contacted' => 'bg-indigo-50 text-indigo-700', 'consultation' => 'bg-violet-50 text-violet-700', 'documents' => 'bg-amber-50 text-amber-800', 'submitted' => 'bg-teal-50 text-teal-700', 'closed' => 'bg-slate-200 text-slate-600', 'decision' => 'bg-emerald-100 text-emerald-700'],
            ],
            ['title' => 'Came from', 'name' => 'leads.source', 'value' => 'source', 'type' => 'hidden'],
            ['title' => 'Assigned to', 'name' => 'users.name', 'value' => 'assignee_name', 'type' => 'text'],
            ['title' => 'Phone', 'name' => 'leads.phone', 'value' => 'phone', 'type' => 'hidden'],
            ['title' => 'Phone key', 'name' => 'leads.phone_key', 'value' => 'phone_key', 'type' => 'hidden'],
            ['title' => '', 'name' => 'leads.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.leads.show', ':id'), 'label' => 'View',
            ],
        ];
    }

    public function query(Request $request): Builder
    {
        return Lead::query()
            ->leftJoin('services', 'services.id', '=', 'leads.service_id')
            ->leftJoin('packages', 'packages.id', '=', 'leads.package_id')
            ->leftJoin('programs', 'programs.id', '=', 'leads.program_id')
            ->leftJoin('users', 'users.id', '=', 'leads.assigned_to')
            ->select([
                'leads.id',
                'leads.name',
                'leads.created_at',
                'leads.phone',
                'leads.phone_key',
                'leads.email',
                'leads.status',
                'leads.source',
                'services.name as service_name',
                'packages.name as package_name',
                'programs.name as program_name',
                'users.name as assignee_name',
            ])
            // Only the eligibility check gives a score; other enquiries show a dash, not a zero.
            ->selectRaw('CASE WHEN leads.form_version IS NULL THEN NULL ELSE leads.score END as score, CASE WHEN leads.form_version IS NULL THEN NULL ELSE leads.band END as band')
            ->when($request->status, function ($q, $status) {
                $q->where('leads.status', $status);
            })
            ->when($request->band, function ($q, $band) {
                $q->where('leads.band', $band)->whereNotNull('leads.form_version');
            })
            ->when($request->service_id, function ($q, $serviceId) {
                $q->where('leads.service_id', $serviceId);
            })
            ->when($request->package_id, function ($q, $packageId) {
                $q->where('leads.package_id', $packageId);
            })
            ->when($request->program_id, function ($q, $programId) {
                $q->where('leads.program_id', $programId);
            })
            ->when($request->source, function ($q, $source) {
                $q->where('leads.source', $source);
            })
            ->when($request->assigned_to, function ($q, $assignedTo) {
                $q->where('leads.assigned_to', $assignedTo);
            })
            ->when($request->from, function ($q, $from) {
                $q->whereDate('leads.created_at', '>=', $from);
            })
            ->when($request->to, function ($q, $to) {
                $q->whereDate('leads.created_at', '<=', $to);
            });
    }
}
