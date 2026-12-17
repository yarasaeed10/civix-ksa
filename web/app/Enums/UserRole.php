<?php

namespace App\Enums;

enum UserRole: string
{
    case Citizen = 'citizen';
    case Employee = 'employee';
    case Supervisor = 'supervisor';

    public function label(): string
    {
        return match ($this) {
            self::Citizen => 'مواطن',
            self::Employee => 'موظف',
            self::Supervisor => 'مشرف',
        };
    }
}
