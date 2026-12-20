<?php

namespace App\Services;

use App\Http\Requests\Admin\EligibilityFormRequest;
use App\Models\EligibilityForm;
use App\Models\Lead;
use App\Models\Program;
use Illuminate\Support\Facades\DB;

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

    public function create(EligibilityFormRequest $request): EligibilityForm
    {
        return DB::transaction(function () use ($request) {
            $form = EligibilityForm::query()->create([
                'program_id' => $request->validated('program_id'),
                'version' => 1 + (int) EligibilityForm::query()->where('program_id', $request->validated('program_id'))->max('version'),
                'is_active' => $request->boolean('is_active'),
            ]);

            return $this->saveQuestions($request, $form);
        });
    }

    /**
     * Save the questions. Once clients have answered a version it stays as it was,
     * so their results keep making sense, and the changes become the next version.
     */
    public function update(EligibilityFormRequest $request, EligibilityForm $form): EligibilityForm
    {
        if ($request->integer('program_id') !== $form->program_id || $this->isAnswered($form)) {
            return $this->create($request);
        }

        return DB::transaction(function () use ($request, $form) {
            $form->update(['is_active' => $request->boolean('is_active')]);
            $form->fields()->delete();

            return $this->saveQuestions($request, $form);
        });
    }

    public function delete(EligibilityForm $form): void
    {
        $form->delete();
    }

    public function isAnswered(EligibilityForm $form): bool
    {
        return Lead::query()
            ->withTrashed()
            ->where('leads.program_id', $form->program_id)
            ->where('leads.form_version', $form->version)
            ->exists();
    }

    /**
     * A programme uses one form at a time, so switching one on switches the others off.
     */
    private function saveQuestions(EligibilityFormRequest $request, EligibilityForm $form): EligibilityForm
    {
        $form->fields()->createMany($request->validated('fields'));

        if ($form->is_active) {
            EligibilityForm::query()
                ->where('program_id', $form->program_id)
                ->whereKeyNot($form->id)
                ->update(['is_active' => false]);
        }

        return $form;
    }
}
