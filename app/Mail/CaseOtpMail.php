<?php

namespace App\Mail;

use App\Models\CaseFile;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CaseOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CaseFile $caseFile, public string $code) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your Global Gates case tracker code');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.case-otp');
    }
}
