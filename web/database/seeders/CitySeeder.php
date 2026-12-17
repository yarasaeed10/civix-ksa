<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Demo cities with real coordinates, each with 5 neighborhoods
     * (neighborhood coordinates are approximate centers).
     */
    public function run(): void
    {
        $cities = [
            [
                'region' => 'Makkah',
                'name_ar' => 'جدة', 'name_en' => 'Jeddah', 'lat' => 21.5433, 'lng' => 39.1728,
                'neighborhoods' => [
                    ['الروضة', 'Al Rawdah', 21.5600, 39.1560],
                    ['الصفا', 'Al Safa', 21.5800, 39.2110],
                    ['النعيم', 'Al Naeem', 21.6210, 39.1540],
                    ['الحمراء', 'Al Hamra', 21.5170, 39.1630],
                    ['البلد', 'Al Balad', 21.4858, 39.1867],
                ],
            ],
            [
                'region' => 'Riyadh',
                'name_ar' => 'الرياض', 'name_en' => 'Riyadh', 'lat' => 24.7136, 'lng' => 46.6753,
                'neighborhoods' => [
                    ['العليا', 'Al Olaya', 24.6950, 46.6850],
                    ['الملز', 'Al Malaz', 24.6660, 46.7310],
                    ['النخيل', 'Al Nakheel', 24.7460, 46.6290],
                    ['الياسمين', 'Al Yasmin', 24.8240, 46.6400],
                    ['السويدي', 'Al Suwaidi', 24.5960, 46.6650],
                ],
            ],
            [
                'region' => 'Eastern Province',
                'name_ar' => 'الدمام', 'name_en' => 'Dammam', 'lat' => 26.4207, 'lng' => 50.0888,
                'neighborhoods' => [
                    ['الفيصلية', 'Al Faisaliyah', 26.4170, 50.0460],
                    ['الشاطئ', 'Al Shati', 26.4560, 50.1140],
                    ['المزروعية', 'Al Mazruiyah', 26.4320, 50.0790],
                    ['الفيحاء', 'Al Fayha', 26.3960, 50.0950],
                    ['الجلوية', 'Al Jalawiyah', 26.4330, 50.1050],
                ],
            ],
        ];

        foreach ($cities as $data) {
            $region = Region::where('name_en', $data['region'])->firstOrFail();

            $city = $region->cities()->create([
                'name_ar' => $data['name_ar'],
                'name_en' => $data['name_en'],
                'lat' => $data['lat'],
                'lng' => $data['lng'],
            ]);

            foreach ($data['neighborhoods'] as [$ar, $en, $lat, $lng]) {
                $city->neighborhoods()->create([
                    'name_ar' => $ar,
                    'name_en' => $en,
                    'lat' => $lat,
                    'lng' => $lng,
                ]);
            }
        }
    }
}
