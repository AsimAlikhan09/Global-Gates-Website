<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\PreparesContent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CountryRequest extends FormRequest
{
    use PreparesContent;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => $this->slugFrom('name')]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash:ascii', Rule::unique('countries', 'slug')->ignore($this->route('country'))],
            'flag' => ['required', 'string', 'size:2', 'alpha:ascii'],
            'summary' => ['nullable', 'string', 'max:500'],
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
