<?php

namespace App\Enums;

enum ReportStatus: string
{
    case New = 'new';
    case Received = 'received';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::New => 'جديد',
            self::Received => 'تم الاستلام',
            self::InProgress => 'قيد المعالجة',
            self::Resolved => 'تم الحل',
            self::Rejected => 'مرفوض',
        };
    }

    /** A closed report needs no more work. */
    public function isClosed(): bool
    {
        return in_array($this, [self::Resolved, self::Rejected], true);
    }
}
