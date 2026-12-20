<?php

namespace App\Http\Requests\Concerns;

use App\Rules\Phone;
use Illuminate\Validation\Rule;

/**
 * Rules shared by every form that brings in a client.
 */
trait EnquiryRules
{
    /**
     * @param  array<int, string>  $first  rules that run before the others, such as "sometimes"
     * @return array<string, array<int, mixed>>
     */
    protected function contactRules(array $first = []): array
    {
        return [
            'name' => [...$first, 'required', 'string', 'max:120'],
            'phone' => [...$first, 'required', 'string', 'max:32', new Phone],
            'email' => [...$first, 'nullable', 'email', 'max:150'],
        ];
    }

    /**
     * What the client is asking about. A package must belong to the chosen service.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function interestRules(): array
    {
        return [
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'package_id' => ['nullable', 'integer', Rule::exists('packages', 'id')->where(function ($q) {
                $q->when($this->input('service_id'), function ($q, $serviceId) {
                    $q->where('service_id', $serviceId);
                });
            })],
        ];
    }

    /**
     * Public forms only: the campaign the visitor came from, and a trap field people never see.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function websiteRules(): array
    {
        return [
            'utm_source' => ['nullable', 'string', 'max:120'],
            'utm_medium' => ['nullable', 'string', 'max:120'],
            'utm_campaign' => ['nullable', 'string', 'max:120'],
            'website' => ['prohibited'],
            'consent' => ['accepted'],
        ];
    }
}
