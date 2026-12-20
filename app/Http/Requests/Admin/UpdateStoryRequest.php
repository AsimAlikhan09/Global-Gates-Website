<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'country_id' => ['nullable', 'exists:countries,id'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'proof_media' => ['nullable', 'string', 'max:255'],
            'consent_at' => ['nullable', 'date'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
