<?php

namespace App\Services;

use App\Mail\BookingConfirmationMail;
use App\Mail\CaseOtpMail;
use App\Mail\StrongLeadAlertMail;
use App\Models\CaseFile;
use App\Models\Consultation;
use App\Models\Lead;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function __construct(private WhatsAppService $whatsapp) {}

    /**
     * Confirm a booked consultation over email and WhatsApp.
     */
    public function bookingConfirmation(Consultation $consultation): void
    {
        $lead = $consultation->lead;

        if ($lead->email) {
            Mail::to($lead->email)->send(new BookingConfirmationMail($consultation));
        }

        $this->whatsapp->send($lead->phone, sprintf(
            'Global Gates: your %s consultation is booked for %s. We will confirm shortly.',
            $consultation->mode->value,
            $consultation->slot_at->format('d M Y, H:i'),
        ));
    }

    /**
     * Deliver a case tracker one-time code.
     */
    public function caseOtp(CaseFile $case, string $code): void
    {
        $lead = $case->lead;

        if ($lead->email) {
            Mail::to($lead->email)->send(new CaseOtpMail($case, $code));
        }

        $this->whatsapp->send($lead->phone, sprintf(
            'Global Gates: your case tracker code for %s is %s. It expires in 5 minutes.',
            $case->case_code,
            $code,
        ));
    }

    /**
     * Alert the team about a high-scoring lead.
     */
    public function strongLead(Lead $lead): void
    {
        $recipient = config('services.admin_alert_email');

        if ($recipient) {
            Mail::to($recipient)->send(new StrongLeadAlertMail($lead));
        }
    }
}
