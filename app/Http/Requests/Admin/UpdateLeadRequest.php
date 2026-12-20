<?php

namespace App\Http\Requests\Admin;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Http\Requests\Concerns\EnquiryRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeadRequest extends FormRequest
{
    use EnquiryRules;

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
            // The pipeline sends only the status, the edit form sends everything: rules run on what is sent.
            ...$this->contactRules(['sometimes']),
            ...$this->interestRules(),
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'source' => ['sometimes', 'required', Rule::enum(LeadSource::class)],
            'status' => ['sometimes', 'required', Rule::enum(LeadStatus::class)],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}
