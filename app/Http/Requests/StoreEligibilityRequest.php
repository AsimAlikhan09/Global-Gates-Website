<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\EnquiryRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreEligibilityRequest extends FormRequest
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
            ...$this->contactRules(),
            ...$this->websiteRules(),
            'answers' => ['nullable', 'array', 'max:60'],
            'answers.*' => ['nullable', 'string', 'max:190'],
        ];
    }
}
