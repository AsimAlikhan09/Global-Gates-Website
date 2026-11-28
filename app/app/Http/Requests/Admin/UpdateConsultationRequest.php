<?php

namespace App\Http\Requests\Admin;

use App\Enums\ConsultationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConsultationRequest extends FormRequest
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
            'status' => ['required', Rule::enum(ConsultationStatus::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
