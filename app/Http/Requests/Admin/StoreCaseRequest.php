<?php

namespace App\Http\Requests\Admin;

use App\Enums\CaseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'lead_id' => ['required', 'integer', 'exists:leads,id',
                Rule::unique('cases', 'lead_id')->whereNull('deleted_at'),
            ],
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'stage_id' => ['nullable', 'integer', 'exists:case_stages,id'],
            'status' => ['nullable', Rule::enum(CaseStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'lead_id.unique' => 'This lead already has an open case.',
        ];
    }
}
