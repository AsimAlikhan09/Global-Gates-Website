<?php

namespace App\Http\Requests\Admin;

use App\Enums\Scene;
use App\Http\Requests\Concerns\PreparesContent;
use App\Support\HtmlCleaner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    use PreparesContent;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->slugFrom('title'),
            'body' => HtmlCleaner::clean((string) $this->input('body')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:200', 'alpha_dash:ascii', Rule::unique('posts', 'slug')->ignore($this->route('post'))],
            'category' => ['nullable', 'string', 'max:60'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:200000'],
            'author' => ['nullable', 'string', 'max:100'],
            'scene' => ['nullable', Rule::enum(Scene::class)],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=800,min_height=400,max_width=8000,max_height=8000'],
            'remove_cover' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ];
    }
}
