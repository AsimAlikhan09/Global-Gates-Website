<?php

namespace App\Services;

use App\Http\Requests\Admin\CaseStageRequest;
use App\Models\CaseStage;
use App\Models\Program;

class CaseStageService
{
    /**
     * Program options for the case-stage forms.
     *
     * @return array<string, mixed>
     */
    public function filterOptions(): array
    {
        return [
            'programs' => Program::query()->select(['id', 'name'])->orderBy('name')->get(),
        ];
    }

    public function create(CaseStageRequest $request): CaseStage
    {
        return CaseStage::query()->create($request->validated());
    }

    public function update(CaseStageRequest $request, CaseStage $stage): CaseStage
    {
        $stage->update($request->validated());

        return $stage;
    }

    public function delete(CaseStage $stage): void
    {
        $stage->delete();
    }
}
