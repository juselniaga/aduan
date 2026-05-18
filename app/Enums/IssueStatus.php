<?php

namespace App\Enums;

enum IssueStatus: string
{
    case Submitted = 'submitted';
    case Reviewing = 'reviewing';
    case NeedInfo = 'need_info';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Closed = 'closed';
    case Rejected = 'rejected';

    public function isOpen(): bool
    {
        return ! in_array($this, [self::Closed, self::Rejected], true);
    }
}
