<?php

namespace App\Enums;

enum LeadBand: string
{
    case Strong = 'strong';
    case Possible = 'possible';
    case NotYet = 'not_yet';

    /**
     * Resolve a band from a score ratio (0.0 - 1.0).
     */
    public static function fromRatio(float $ratio): self
    {
        if ($ratio >= 0.7) {
            return self::Strong;
        }

        if ($ratio >= 0.4) {
            return self::Possible;
        }

        return self::NotYet;
    }
}
