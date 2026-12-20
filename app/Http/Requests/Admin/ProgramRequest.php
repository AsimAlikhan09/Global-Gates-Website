<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\PreparesContent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramRequest extends FormRequest
{
    use PreparesContent;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->slugFrom('name'),
            'checklist' => $this->lines('checklist'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'alpha_dash:ascii', Rule::unique('programs', 'slug')->ignore($this->route('program'))],
            'code' => ['required', 'string', 'max:20'],
            'summary' => ['nullable', 'string', 'max:500'],
            'checklist' => ['nullable', 'array', 'max:40'],
            'checklist.*' => ['string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
