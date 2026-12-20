<?php

namespace App\Http\Requests;

use App\Rules\Phone;
use Illuminate\Foundation\Http\FormRequest;

class SendCaseOtpRequest extends FormRequest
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
            'case_code' => ['required', 'string', 'max:32'],
            'phone' => ['required', 'string', 'max:32', new Phone],
        ];
    }
}
