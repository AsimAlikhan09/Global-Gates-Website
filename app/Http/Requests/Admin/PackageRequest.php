<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\PreparesContent;
use App\Models\Package;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PackageRequest extends FormRequest
{
    use PreparesContent;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'features' => $this->lines('features'),
            'features_ur' => $this->lines('features_ur'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'name' => ['required', 'string', 'max:150'],
            'name_ur' => ['nullable', 'string', 'max:150'],
            'summary' => ['nullable', 'string', 'max:500'],
            'summary_ur' => ['nullable', 'string', 'max:500'],
            'features' => ['nullable', 'array', 'max:15'],
            'features.*' => ['string', 'max:255'],
            'features_ur' => ['nullable', 'array', 'max:15'],
            'features_ur.*' => ['string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'currency' => ['required', Rule::in(Package::CURRENCIES)],
            'duration' => ['nullable', 'string', 'max:60'],
            'duration_ur' => ['nullable', 'string', 'max:60'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
