<?php

namespace App\Http\Requests;

use App\Enums\ConsultationMode;
use App\Enums\ConsultationStatus;
use App\Http\Requests\Concerns\EnquiryRules;
use App\Services\BookingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    use EnquiryRules;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slot_at' => trim($this->input('date').' '.$this->input('time')).':00']);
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
            'program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'date' => ['required', 'date_format:Y-m-d', 'before:'.now()->addMonths(6)->toDateString()],
            'time' => ['required', Rule::in(BookingService::SLOTS)],
            'mode' => ['required', Rule::enum(ConsultationMode::class)],
            'message' => ['nullable', 'string', 'max:1000'],
            'slot_at' => [
                'bail', 'required', 'date',
                'after:'.BookingService::officeNow()->format('Y-m-d H:i'),
                Rule::unique('consultations', 'slot_at')
                    ->where('mode', $this->input('mode'))
                    ->whereNot('status', ConsultationStatus::Cancelled->value),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slot_at.unique' => __('site.slot_taken'),
            'slot_at.after' => __('site.slot_past'),
            'time.in' => __('site.slot_invalid'),
        ];
    }
}
