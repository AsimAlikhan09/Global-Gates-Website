<?php

namespace App\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Consultation = 'consultation';
    case Documents = 'documents';
    case Submitted = 'submitted';
    case Decision = 'decision';
    case Closed = 'closed';
}
