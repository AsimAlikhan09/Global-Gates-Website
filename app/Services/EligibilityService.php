<?php

namespace App\Services;

use App\Enums\LeadBand;
use App\Http\Requests\StoreEligibilityRequest;
use App\Jobs\NotifyAdminOfStrongLeadJob;
use App\Models\EligibilityField;
use App\Models\EligibilityForm;
use App\Models\Lead;
use App\Models\Program;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EligibilityService
{
    /**
     * The active eligibility form for a program, with its fields eager loaded.
     */
    public function formFor(Program $program): EligibilityForm
    {
        $form = $program->eligibilityForms()->active()->latest('version')->first();

        if ($form === null) {
            throw new NotFoundHttpException('No eligibility form is configured for this program.');
        }

        return $form->load('fields');
    }

    /**
     * The form version a lead answered, used to explain the result field by field.
     */
    public function formAnswered(Program $program, Lead $lead): ?EligibilityForm
    {
        return $program->eligibilityForms()
            ->where('version', $lead->form_version)
            ->with('fields')
            ->first();
    }

    /**
     * Score the submitted answers and persist the resulting lead.
     *
     * Scoring is resolved in a single SQL aggregation: a field contributes its
     * weight only when the submitted answer is listed in the field's qualifying
     * set. The CASE expression is built from the form's field definitions so the
     * query stays portable across MySQL and SQLite (no JSON_CONTAINS).
     */
    public function evaluate(StoreEligibilityRequest $request, EligibilityForm $form): Lead
    {
        $answers = $request->validated('answers') ?? [];
        $scoring = $this->scoreQuery($form, $answers);

        $score = (int) EligibilityField::query()
            ->where('form_id', $form->id)
            ->selectRaw($scoring['expression'].' as score', $scoring['bindings'])
            ->value('score');

        $max = (int) EligibilityField::query()
            ->where('form_id', $form->id)
            ->sum('weight');

        $lead = Lead::query()->create([
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
            'email' => $request->validated('email'),
            'program_id' => $form->program_id,
            'form_version' => $form->version,
            'score' => $score,
            'band' => LeadBand::fromRatio($max > 0 ? $score / $max : 0.0),
            'answers' => $answers,
            'source' => $request->validated('source') ?? 'eligibility',
            'utm_source' => $request->validated('utm_source'),
            'utm_medium' => $request->validated('utm_medium'),
            'utm_campaign' => $request->validated('utm_campaign'),
        ]);

        if ($lead->band === LeadBand::Strong) {
            dispatch(new NotifyAdminOfStrongLeadJob($lead));
        }

        return $lead;
    }

    /**
     * The portable SQL fragment that sums the weight of every qualifying answer.
     *
     * The CASE expression is assembled from the form's field definitions so the
     * query works identically on MySQL and SQLite (no JSON_CONTAINS needed).
     *
     * @param  array<string, mixed>  $answers
     * @return array{expression: string, bindings: array<int, mixed>}
     */
    private function scoreQuery(EligibilityForm $form, array $answers): array
    {
        $expression = '';
        $bindings = [];

        foreach ($form->fields as $field) {
            foreach ($field->rules['qualifying'] ?? [] as $qualifying) {
                $expression .= sprintf(' WHEN `key` = ? AND ? = ? THEN %d', $field->weight);
                $bindings[] = $field->key;
                $bindings[] = $answers[$field->key] ?? null;
                $bindings[] = $qualifying;
            }
        }

        return [
            'expression' => 'SUM(CASE'.$expression.' ELSE 0 END)',
            'bindings' => $bindings,
        ];
    }
}
