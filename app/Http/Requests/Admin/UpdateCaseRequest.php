<?php

namespace App\Http\Requests\Admin;

use App\Enums\CaseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCaseRequest extends FormRequest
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
            'stage_id' => ['nullable', 'integer', 'exists:case_stages,id'],
            'status' => ['required', Rule::enum(CaseStatus::class)],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
