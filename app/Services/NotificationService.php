<?php

namespace App\Services;

use App\Mail\BookingConfirmationMail;
use App\Mail\CaseOtpMail;
use App\Mail\LeadAlertMail;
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
     * Tell the office about a new enquiry and what it is for.
     */
    public function newLead(Lead $lead): void
    {
        if (config('services.admin_alert_email')) {
            Mail::to(config('services.admin_alert_email'))
                ->send(new LeadAlertMail($lead->load(['service:id,name', 'package:id,name', 'program:id,name'])));
        }
    }
}
