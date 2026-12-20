<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NotifyAdminOfStrongLeadJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lead $lead) {}

    public function handle(NotificationService $notifications): void
    {
        $notifications->strongLead($this->lead);
    }
}
