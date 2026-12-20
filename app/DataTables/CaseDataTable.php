<?php

namespace App\DataTables;

use App\Models\CaseFile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CaseDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'cases.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Case Code', 'name' => 'cases.case_code', 'value' => 'case_code', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'cases.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Lead', 'name' => 'leads.name', 'value' => 'lead_name', 'type' => 'text'],
            ['title' => 'Program', 'name' => 'programs.name', 'value' => 'program_name', 'type' => 'text'],
            ['title' => 'Stage', 'name' => 'case_stages.name', 'value' => 'stage_name', 'type' => 'text'],
            ['title' => 'Status', 'name' => 'cases.status', 'value' => 'status', 'type' => 'map',
                'map' => ['open' => 'Open', 'in_progress' => 'In Progress', 'decided' => 'Decided', 'closed' => 'Closed'],
                'class' => ['open' => 'bg-sky-100 text-sky-700', 'in_progress' => 'bg-amber-100 text-amber-700', 'decided' => 'bg-emerald-100 text-emerald-700', 'closed' => 'bg-slate-200 text-slate-600'],
            ],
            ['title' => '', 'name' => 'cases.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.cases.show', ':id'), 'label' => 'View',
            ],
        ];
    }

    public function query(Request $request): Builder
    {
        return CaseFile::query()
            ->leftJoin('leads', 'leads.id', '=', 'cases.lead_id')
            ->leftJoin('programs', 'programs.id', '=', 'cases.program_id')
            ->leftJoin('case_stages', 'case_stages.id', '=', 'cases.stage_id')
            ->select([
                'cases.id',
                'cases.case_code',
                'cases.created_at',
                'cases.status',
                'leads.name as lead_name',
                'programs.name as program_name',
                'case_stages.name as stage_name',
            ])
            ->when($request->status, function ($q, $status) {
                $q->where('cases.status', $status);
            })
            ->when($request->program_id, function ($q, $programId) {
                $q->where('cases.program_id', $programId);
            })
            ->when($request->stage_id, function ($q, $stageId) {
                $q->where('cases.stage_id', $stageId);
            })
            ->when($request->from, function ($q, $from) {
                $q->whereDate('cases.created_at', '>=', $from);
            })
            ->when($request->to, function ($q, $to) {
                $q->whereDate('cases.created_at', '<=', $to);
            });
    }
}
