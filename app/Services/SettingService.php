<?php

namespace App\Services;

use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Support\ContentCache;

class SettingService
{
    /** @var array<string, string>|null */
    private ?array $values = null;

    public function __construct(private ActivityService $activity) {}

    /**
     * All settings merged over the defaults. Read once per request, then from the content cache.
     *
     * @return array<string, string>
     */
    public function values(): array
    {
        return $this->values ??= ContentCache::remember('settings', function (): array {
            return Setting::query()->whereNotNull('value')->pluck('value', 'key')->all() + Setting::DEFAULTS;
        });
    }

    public function update(SettingRequest $request): void
    {
        Setting::query()->upsert(
            [
                ['key' => 'company_name', 'value' => $request->validated('company_name')],
                ['key' => 'license_number', 'value' => $request->validated('license_number')],
                ['key' => 'phone', 'value' => $request->validated('phone')],
                ['key' => 'whatsapp', 'value' => $request->validated('whatsapp')],
                ['key' => 'email', 'value' => $request->validated('email')],
                ['key' => 'address', 'value' => $request->validated('address')],
            ],
            ['key'],
            ['value'],
        );

        ContentCache::flush();
        $this->values = null;

        $this->activity->log('settings.updated', new Setting(['key' => 'site']));
    }
}
