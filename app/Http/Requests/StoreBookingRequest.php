<?php

namespace App\Http\Requests;

use App\Enums\ConsultationMode;
use App\Services\BookingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slot_at' => trim($this->input('date').' '.$this->input('time')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:150'],
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', Rule::in(BookingService::SLOTS)],
            'mode' => ['required', Rule::enum(ConsultationMode::class)],
            'message' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
            'slot_at' => ['required', Rule::unique('consultations', 'slot_at')->where('mode', $this->input('mode'))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slot_at.unique' => 'That slot has just been taken. Please pick another time.',
            'time.in' => 'Please choose one of the offered slots.',
        ];
    }
}
