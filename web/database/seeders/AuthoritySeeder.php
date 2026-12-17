<?php

namespace Database\Seeders;

use App\Enums\AuthorityType;
use App\Models\Category;
use App\Models\City;
use Illuminate\Database\Seeder;

class AuthoritySeeder extends Seeder
{
    /**
     * In every demo city: the municipality (أمانة) handles road problems,
     * and the National Water Company handles water leaks.
     */
    public function run(): void
    {
        $municipalities = [
            'Jeddah' => ['أمانة محافظة جدة', 'Jeddah Municipality'],
            'Riyadh' => ['أمانة منطقة الرياض', 'Riyadh Region Municipality'],
            'Dammam' => ['أمانة المنطقة الشرقية', 'Eastern Province Municipality'],
        ];

        $categoryIds = Category::pluck('id', 'slug');

        foreach ($municipalities as $cityName => [$ar, $en]) {
            $city = City::where('name_en', $cityName)->firstOrFail();

            $municipality = $city->authorities()->create([
                'name_ar' => $ar,
                'name_en' => $en,
                'type' => AuthorityType::Municipality,
            ]);

            $waterCompany = $city->authorities()->create([
                'name_ar' => 'شركة المياه الوطنية - '.$city->name_ar,
                'name_en' => 'National Water Company - '.$city->name_en,
                'type' => AuthorityType::WaterCompany,
            ]);

            $onlyThisCity = ['city_id' => $city->id];

            foreach (['pothole', 'broken_light', 'garbage', 'road_obstacle'] as $slug) {
                $municipality->categories()->attach($categoryIds[$slug], $onlyThisCity);
            }

            $waterCompany->categories()->attach($categoryIds['water_leak'], $onlyThisCity);
        }
    }
}
