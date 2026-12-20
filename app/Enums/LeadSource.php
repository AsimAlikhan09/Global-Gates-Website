<?php

namespace App\Enums;

enum LeadSource: string
{
    case Eligibility = 'eligibility';
    case Booking = 'booking';
    case Contact = 'contact';
    case Chat = 'chat';
    case Phone = 'phone';
    case WhatsApp = 'whatsapp';
    case WalkIn = 'walk_in';
    case Referral = 'referral';
    case Social = 'social';

    public const LABELS = [
        'eligibility' => 'Eligibility check',
        'booking' => 'Booking form',
        'contact' => 'Contact form',
        'chat' => 'Live chat',
        'phone' => 'Phone call',
        'whatsapp' => 'WhatsApp',
        'walk_in' => 'Walk-in',
        'referral' => 'Referral',
        'social' => 'Social media',
    ];
}
