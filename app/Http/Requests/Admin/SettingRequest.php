<?php

namespace App\Http\Requests\Admin;

use App\Rules\Phone;
use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // wa.me links need digits only, whatever way the number is typed.
        $this->merge(['whatsapp' => preg_replace('/\D/', '', (string) $this->input('whatsapp'))]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:120'],
            'license_number' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32', new Phone],
            'whatsapp' => ['required', 'digits_between:10,15'],
            'email' => ['required', 'email', 'max:190'],
            'address' => ['required', 'string', 'max:255'],
        ];
    }
}
