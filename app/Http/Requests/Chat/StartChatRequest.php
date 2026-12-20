<?php

namespace App\Http\Requests\Chat;

use App\Rules\Phone;
use Illuminate\Foundation\Http\FormRequest;

class StartChatRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32', new Phone],
            'message' => ['required', 'string', 'max:2000'],
            'started_from' => ['nullable', 'string', 'max:255'],
            'website' => ['prohibited'],
        ];
    }
}
