<?php

namespace App\Services;

use App\Http\Requests\Admin\StoreProgramRequest;
use App\Http\Requests\Admin\UpdateProgramRequest;
use App\Models\Country;
use App\Models\Program;
use App\Support\ContentCache;

class ProgramService
{
    /**
     * Load a program with its country, active eligibility form and FAQs.
     */
    public function show(Program $program): Program
    {
        return $program->load([
            'country:id,name,slug,flag',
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
        ];
    }

    public function create(StoreProgramRequest $request): Program
    {
        ContentCache::flush();

        return Program::query()->create($request->validated());
    }

    public function update(UpdateProgramRequest $request, Program $program): Program
    {
        $program->update($request->validated());
        ContentCache::flush();

        return $program;
    }

    public function delete(Program $program): void
    {
        $program->delete();
        ContentCache::flush();
    }
}
