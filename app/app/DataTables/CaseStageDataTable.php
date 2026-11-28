<?php

namespace App\DataTables;

use App\Models\CaseStage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CaseStageDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'case_stages.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Program', 'name' => 'programs.name', 'value' => 'program_name', 'type' => 'text'],
            ['title' => 'Stage', 'name' => 'case_stages.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Sort Order', 'name' => 'case_stages.sort_order', 'value' => 'sort_order', 'type' => 'number'],
            ['title' => '', 'name' => 'case_stages.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.case-stages.edit', ':id'), 'label' => 'Edit',
            ],
        ];
    }

    public function query(Request $request): Builder
    {
        return CaseStage::query()
            ->leftJoin('programs', 'programs.id', '=', 'case_stages.program_id')
            ->select([
                'case_stages.id',
                'case_stages.name',
                'case_stages.sort_order',
                'case_stages.program_id',
                'programs.name as program_name',
            ])
            ->when($request->program_id, function ($q, $programId) {
                $q->where('case_stages.program_id', $programId);
            });
    }
}
