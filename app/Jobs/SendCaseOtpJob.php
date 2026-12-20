<?php

namespace App\Jobs;

use App\Models\CaseFile;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendCaseOtpJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public CaseFile $caseFile, public string $code) {}

    public function handle(NotificationService $notifications): void
    {
        $notifications->caseOtp($this->caseFile, $this->code);
    }
}
