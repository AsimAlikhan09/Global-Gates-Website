<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EligibilityFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The question editor posts its rows as one JSON value.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('fields'))) {
            $this->merge(['fields' => json_decode($this->input('fields'), true)]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'is_active' => ['boolean'],
            'fields' => ['required', 'array', 'min:1', 'max:30'],
            'fields.*.key' => ['required', 'string', 'max:60', 'alpha_dash:ascii', 'distinct'],
            'fields.*.label' => ['required', 'string', 'max:255'],
            'fields.*.weight' => ['required', 'integer', 'min:0', 'max:100'],
            'fields.*.options' => ['required', 'array', 'min:2', 'max:20'],
            'fields.*.options.*' => ['required', 'string', 'max:100'],
            'fields.*.rules' => ['required', 'array:qualifying'],
            'fields.*.rules.qualifying' => ['present', 'array'],
            'fields.*.rules.qualifying.*' => ['string', 'max:100'],
            'fields.*.sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
