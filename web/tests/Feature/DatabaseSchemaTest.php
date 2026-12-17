<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Authority;
use App\Models\Category;
use App\Models\City;
use App\Models\Region;
use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_seeders_fill_the_lookup_tables(): void
    {
        $this->assertSame(13, Region::count());
        $this->assertSame(3, City::count());
        $this->assertSame(6, Category::count());
        $this->assertSame(5, City::where('name_en', 'Jeddah')->first()->neighborhoods()->count());
        $this->assertGreaterThanOrEqual(20, Report::count());
    }

    public function test_each_category_is_routed_to_the_right_authority(): void
    {
        $jeddah = City::where('name_en', 'Jeddah')->first();
        $leak = Category::where('slug', 'water_leak')->first();
        $pothole = Category::where('slug', 'pothole')->first();

        $this->assertSame('National Water Company - Jeddah', Authority::responsibleFor($jeddah->id, $leak->id)->name_en);
        $this->assertSame('Jeddah Municipality', Authority::responsibleFor($jeddah->id, $pothole->id)->name_en);
    }

    public function test_a_new_report_gets_a_tracking_code_and_defaults(): void
    {
        $jeddah = City::where('name_en', 'Jeddah')->first();
        $last = Report::nextTrackingCode();

        $report = Report::create([
            'region_id' => $jeddah->region_id,
            'city_id' => $jeddah->id,
            'lat' => 21.5,
            'lng' => 39.2,
            'photo_path' => 'reports/test.jpg',
        ])->refresh();

        $this->assertSame($last, $report->tracking_code);
        $this->assertMatchesRegularExpression('/^CVX-\d{4}-\d{6}$/', $report->tracking_code);
        $this->assertSame(ReportStatus::New, $report->status);
        $this->assertTrue($report->isAnonymous());
        $this->assertSame(1, $report->reporters_count);
    }

    public function test_duplicates_point_to_their_original(): void
    {
        $original = Report::has('duplicates')->first();

        $this->assertNotNull($original);
        $this->assertSame($original->reporters_count - 1, $original->duplicates()->count());
        $this->assertTrue($original->duplicates->first()->duplicateOf->is($original));
    }
}
