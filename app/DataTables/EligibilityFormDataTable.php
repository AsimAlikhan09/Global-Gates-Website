<?php

namespace App\DataTables;

use App\Models\EligibilityForm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class EligibilityFormDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'eligibility_forms.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Program', 'name' => 'programs.name', 'value' => 'program_name', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'eligibility_forms.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Version', 'name' => 'eligibility_forms.version', 'value' => 'version', 'type' => 'number'],
            ['title' => 'Active', 'name' => 'eligibility_forms.is_active', 'value' => 'is_active', 'type' => 'bool'],
            ['title' => '', 'name' => 'eligibility_forms.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.eligibility-forms.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return EligibilityForm::query()
            ->leftJoin('programs', 'programs.id', '=', 'eligibility_forms.program_id')
            ->select(['eligibility_forms.id', 'eligibility_forms.created_at', 'eligibility_forms.version', 'eligibility_forms.is_active', 'programs.name as program_name'])
            ->when($request->program_id, function ($q, $programId) {
                $q->where('eligibility_forms.program_id', $programId);
            })
            ->when($request->active, function ($q, $active) {
                $q->where('eligibility_forms.is_active', $active === 'yes');
            });
    }
}
