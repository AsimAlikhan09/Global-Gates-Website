<?php

namespace App\Jobs;

use App\Models\Consultation;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendBookingConfirmationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Consultation $consultation) {}

    public function handle(NotificationService $notifications): void
    {
        $notifications->bookingConfirmation($this->consultation);
    }
}
