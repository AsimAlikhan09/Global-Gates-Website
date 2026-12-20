<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\EnquiryRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
            ...$this->interestRules(),
            ...$this->websiteRules(),
            'message' => ['required', 'string', 'max:2000'],
        ];
    }
}
