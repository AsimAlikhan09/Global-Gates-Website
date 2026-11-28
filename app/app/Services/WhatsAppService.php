<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Deliver a WhatsApp message through the configured provider, or log it
     * when no provider credentials are present (local / staging).
     */
    public function send(string $phone, string $message): void
    {
        $endpoint = config('services.whatsapp.endpoint');

        if (blank($endpoint)) {
            Log::info('WhatsApp message (provider not configured).', [
                'phone' => $phone,
                'message' => $message,
            ]);

            return;
        }

        Http::withToken(config('services.whatsapp.token'))
            ->post($endpoint, [
                'from' => config('services.whatsapp.from'),
                'to' => $phone,
                'message' => $message,
            ])
            ->throw();
    }
}
