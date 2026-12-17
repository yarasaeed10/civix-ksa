<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * The 6 problem categories the AI can recognize.
     */
    public function run(): void
    {
        $categories = [
            ['pothole', 'حفرة أو حفريات', 'Pothole or excavation', '🕳️'],
            ['water_leak', 'تسريب مياه', 'Water leak', '💧'],
            ['broken_light', 'إنارة معطلة', 'Broken street light', '💡'],
            ['garbage', 'نفايات', 'Garbage', '🗑️'],
            ['road_obstacle', 'عائق في الطريق', 'Road obstacle', '🚧'],
            ['no_issue', 'شارع سليم', 'No issue', '✅'],
        ];

        foreach ($categories as [$slug, $ar, $en, $icon]) {
            Category::create([
                'slug' => $slug,
                'name_ar' => $ar,
                'name_en' => $en,
                'icon' => $icon,
            ]);
        }
    }
}
