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

    /**
     * Place in the pipeline, counted from zero.
     */
    public function step(): int
    {
        return match ($this) {
            self::New => 0,
            self::Contacted => 1,
            self::Consultation => 2,
            self::Documents => 3,
            self::Submitted => 4,
            self::Decision => 5,
            self::Closed => 6,
        };
    }
}
