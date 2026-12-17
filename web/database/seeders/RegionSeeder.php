<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * The 13 administrative regions of Saudi Arabia.
     */
    public function run(): void
    {
        $regions = [
            ['الرياض', 'Riyadh'],
            ['مكة المكرمة', 'Makkah'],
            ['المدينة المنورة', 'Madinah'],
            ['القصيم', 'Al-Qassim'],
            ['المنطقة الشرقية', 'Eastern Province'],
            ['عسير', 'Asir'],
            ['تبوك', 'Tabuk'],
            ['حائل', 'Hail'],
            ['الحدود الشمالية', 'Northern Borders'],
            ['جازان', 'Jazan'],
            ['نجران', 'Najran'],
            ['الباحة', 'Al-Baha'],
            ['الجوف', 'Al-Jouf'],
        ];

        foreach ($regions as [$ar, $en]) {
            Region::create(['name_ar' => $ar, 'name_en' => $en]);
        }
    }
}
