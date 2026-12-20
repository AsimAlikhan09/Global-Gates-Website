<?php

namespace App\Services;

use App\Http\Requests\Admin\ProgramRequest;
use App\Models\Country;
use App\Models\Program;
use App\Models\Service;

class ProgramService
{
    /**
     * Load a program with its country, active eligibility form and FAQs.
     */
    public function show(Program $program): Program
    {
        return $program->load([
            'country:id,name,slug,flag',
            'service:id,name,name_ur,slug,is_active',
            'eligibilityForms' => function ($query) {
                $query->active()->select(['id', 'program_id', 'version', 'is_active']);
            },
            'faqs' => function ($query) {
                $query->select(['id', 'program_id', 'question', 'answer', 'sort_order'])->ordered();
            },
        ]);
    }

    /**
     * Select options for the create/edit forms.
     *
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        return [
            'countries' => Country::query()->select(['id', 'name'])->orderBy('name')->get(),
            'services' => Service::query()->ordered()->get(['id', 'name']),
        ];
    }

    public function create(ProgramRequest $request): Program
    {
        return Program::query()->create($request->validated());
    }

    public function update(ProgramRequest $request, Program $program): Program
    {
        $program->update($request->validated());
        return $program;
    }

    public function delete(Program $program): void
    {
        $program->delete();
    }
}
