<?php

namespace App\Enums;

enum CaseStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Decided = 'decided';
    case Closed = 'closed';
}
