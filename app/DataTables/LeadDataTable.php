<?php

namespace App\DataTables;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class LeadDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'leads.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Name', 'name' => 'leads.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'leads.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Phone', 'name' => 'leads.phone', 'value' => 'phone', 'type' => 'text'],
            ['title' => 'Program', 'name' => 'programs.name', 'value' => 'program_name', 'type' => 'text'],
            ['title' => 'Band', 'name' => 'leads.band', 'value' => 'band', 'type' => 'map',
                'map' => ['strong' => 'Strong', 'possible' => 'Possible', 'not_yet' => 'Not Yet'],
                'class' => ['strong' => 'bg-emerald-100 text-emerald-700', 'possible' => 'bg-amber-100 text-amber-700', 'not_yet' => 'bg-slate-200 text-slate-600'],
            ],
            ['title' => 'Score', 'name' => 'leads.score', 'value' => 'score', 'type' => 'number'],
            ['title' => 'Status', 'name' => 'leads.status', 'value' => 'status', 'type' => 'map',
                'map' => ['new' => 'New', 'contacted' => 'Contacted', 'consultation' => 'Consultation', 'documents' => 'Documents', 'submitted' => 'Submitted', 'decision' => 'Decision', 'closed' => 'Closed'],
                'class' => ['new' => 'bg-blue-100 text-blue-800', 'contacted' => 'bg-indigo-50 text-indigo-700', 'consultation' => 'bg-violet-50 text-violet-700', 'documents' => 'bg-amber-50 text-amber-800', 'submitted' => 'bg-teal-50 text-teal-700', 'closed' => 'bg-slate-200 text-slate-600', 'decision' => 'bg-emerald-100 text-emerald-700'],
            ],
            ['title' => 'Source', 'name' => 'leads.source', 'value' => 'source', 'type' => 'text'],
            ['title' => 'Assignee', 'name' => 'users.name', 'value' => 'assignee_name', 'type' => 'text'],
            ['title' => '', 'name' => 'leads.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.leads.show', ':id'), 'label' => 'View',
            ],
        ];
    }

    public function query(Request $request): Builder
    {
        return Lead::query()
            ->leftJoin('programs', 'programs.id', '=', 'leads.program_id')
            ->leftJoin('users', 'users.id', '=', 'leads.assigned_to')
            ->select([
                'leads.id',
                'leads.name',
                'leads.created_at',
                'leads.phone',
                'leads.score',
                'leads.band',
                'leads.status',
                'leads.source',
                'programs.name as program_name',
                'users.name as assignee_name',
            ])
            ->when($request->status, function ($q, $status) {
                $q->where('leads.status', $status);
            })
            ->when($request->band, function ($q, $band) {
                $q->where('leads.band', $band);
            })
            ->when($request->program_id, function ($q, $programId) {
                $q->where('leads.program_id', $programId);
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
