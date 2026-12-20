<?php

namespace App\Services;

use App\Http\Requests\Admin\StoreEligibilityFormRequest;
use App\Http\Requests\Admin\UpdateEligibilityFormRequest;
use App\Models\EligibilityForm;
use App\Models\Program;

class EligibilityFormService
{
    /**
     * Select options shared by the create and edit forms.
     *
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        return [
            'programs' => Program::query()->select(['id', 'name'])->orderBy('name')->get(),
        ];
    }

    public function create(StoreEligibilityFormRequest $request): EligibilityForm
    {
        return EligibilityForm::query()->create($request->validated());
    }

    public function update(UpdateEligibilityFormRequest $request, EligibilityForm $form): EligibilityForm
    {
        $form->update($request->validated());

        return $form;
    }

    public function delete(EligibilityForm $form): void
    {
        $form->delete();
    }
}
