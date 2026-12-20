<?php

namespace App\Services;

use App\Http\Requests\Admin\StoreCaseStageRequest;
use App\Http\Requests\Admin\UpdateCaseStageRequest;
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

    public function create(StoreCaseStageRequest $request): CaseStage
    {
        return CaseStage::query()->create($request->validated());
    }

    public function update(UpdateCaseStageRequest $request, CaseStage $stage): CaseStage
    {
        $stage->update($request->validated());

        return $stage;
    }

    public function delete(CaseStage $stage): void
    {
        $stage->delete();
    }
}
