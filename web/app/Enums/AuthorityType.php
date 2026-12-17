<?php

namespace App\Enums;

enum AuthorityType: string
{
    case Municipality = 'municipality';
    case WaterCompany = 'water_company';

    public function label(): string
    {
        return match ($this) {
            self::Municipality => 'أمانة',
            self::WaterCompany => 'شركة المياه',
        };
    }
}
