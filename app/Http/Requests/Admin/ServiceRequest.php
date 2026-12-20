<?php

namespace App\Http\Requests\Admin;

use App\Enums\Scene;
use App\Http\Requests\Concerns\PreparesContent;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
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
            'highlights' => $this->lines('highlights'),
            'highlights_ur' => $this->lines('highlights_ur'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'name_ur' => ['nullable', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'alpha_dash:ascii', Rule::unique('services', 'slug')->ignore($this->route('service'))],
            'icon' => ['required', Rule::in(Service::ICONS)],
            'scene' => ['required', Rule::enum(Scene::class)],
            'summary' => ['required', 'string', 'max:500'],
            'summary_ur' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:10000'],
            'body_ur' => ['nullable', 'string', 'max:10000'],
            'highlights' => ['nullable', 'array', 'max:12'],
            'highlights.*' => ['string', 'max:255'],
            'highlights_ur' => ['nullable', 'array', 'max:12'],
            'highlights_ur.*' => ['string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
