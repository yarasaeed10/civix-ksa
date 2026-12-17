<?php

namespace Database\Seeders;

use App\Enums\ReportStatus;
use App\Models\Authority;
use App\Models\Category;
use App\Models\City;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ReportSeeder extends Seeder
{
    /**
     * About 20 sample reports in Jeddah with different statuses and categories.
     */
    public function run(): void
    {
        mt_srand(2026); // same demo data on every run

        $jeddah = City::where('name_en', 'Jeddah')->firstOrFail();
        $neighborhoods = $jeddah->neighborhoods()->pluck('id', 'name_en');
        $categories = Category::pluck('id', 'slug');
        $omar = User::where('email', 'omar@civix.test')->firstOrFail();
        $khaled = User::where('email', 'khaled@civix.test')->firstOrFail();

        // [key, category, neighborhood, status, severity, days ago, anonymous?, description]
        $samples = [
            ['leak-safa', 'water_leak', 'Al Safa', 'in_progress', 4, 12, true, 'مويا تطلع من ماسورة جنب بيت وغرقت نص الشارع'],
            ['pit-rawdah', 'pothole', 'Al Rawdah', 'received', 5, 10, false, 'حفرة كبيرة في نص الطريق، سيارة خربت فيها'],
            ['light-hamra', 'broken_light', 'Al Hamra', 'resolved', 3, 30, false, 'عمود إنارة طافي من أسبوع والشارع مظلم'],
            ['garbage-balad', 'garbage', 'Al Balad', 'resolved', 2, 25, true, 'نفايات متكومة جنب الحاوية'],
            ['obstacle-naeem', 'road_obstacle', 'Al Naeem', 'new', 3, 1, true, 'بقايا بناء مرمية في الطريق'],
            ['pit-safa', 'pothole', 'Al Safa', 'in_progress', 4, 8, false, 'حفريات ما انردمت من شهر'],
            ['leak-rawdah', 'water_leak', 'Al Rawdah', 'received', 3, 5, true, 'تسريب بسيط عند الرصيف'],
            ['light-naeem', 'broken_light', 'Al Naeem', 'new', 2, 2, false, null],
            ['garbage-hamra', 'garbage', 'Al Hamra', 'rejected', 1, 18, true, 'كيس واحد بس'],
            ['noissue-balad', 'no_issue', 'Al Balad', 'rejected', null, 15, true, null],
            ['obstacle-safa', 'road_obstacle', 'Al Safa', 'resolved', 4, 40, false, 'سيارة خربانة متروكة في المسار'],
            ['leak-hamra', 'water_leak', 'Al Hamra', 'resolved', 5, 35, true, 'ماسورة رئيسية مكسورة والمويا مغرقة التقاطع'],
            ['pit-naeem', 'pothole', 'Al Naeem', 'new', 3, 0, true, 'حفرة قدام مدرسة'],
            ['light-balad', 'broken_light', 'Al Balad', 'in_progress', 3, 6, true, 'ثلاث أعمدة طافية'],
            ['garbage-rawdah', 'garbage', 'Al Rawdah', 'received', 2, 4, false, null],
            ['pending-ai', null, 'Al Safa', 'new', null, 0, true, null], // the AI has not classified it yet
            ['pending-ai-2', null, null, 'new', null, 0, true, null],    // no neighborhood detected either
            ['leak-naeem', 'water_leak', 'Al Naeem', 'new', 4, 1, false, 'المويا تجري في الشارع من الصبح'],
        ];

        // Later reports of the same problem, merged into the original: [original key, days ago, anonymous?]
        $duplicates = [
            ['leak-safa', 11, true],
            ['leak-safa', 9, false],
            ['pit-rawdah', 7, true],
        ];

        // Create everything oldest first, so tracking codes go up with time.
        $rows = [
            ...array_map(fn ($row) => ['original', $row[5], $row], $samples),
            ...array_map(fn ($row) => ['duplicate', $row[1], $row], $duplicates),
        ];
        usort($rows, fn ($a, $b) => $b[1] <=> $a[1]);

        $created = [];

        foreach ($rows as [$type, $daysAgo, $row]) {
            $createdAt = Carbon::now()->subDays($daysAgo)->setTime(mt_rand(6, 22), mt_rand(0, 59));

            if ($type === 'original') {
                $created[$row[0]] = $this->createOriginal($row, $createdAt, $jeddah, $neighborhoods, $categories, $khaled, $omar);
            } else {
                $this->createDuplicate($created[$row[0]], $row, $createdAt, $khaled);
            }
        }
    }

    /**
     * @param  array{0: string, 1: ?string, 2: ?string, 3: string, 4: ?int, 5: int, 6: bool, 7: ?string}  $row
     */
    private function createOriginal(array $row, Carbon $createdAt, City $jeddah, Collection $neighborhoods, Collection $categories, User $khaled, User $omar): Report
    {
        [$key, $slug, $hood, $status, $severity, , $anonymous, $description] = $row;

        $categoryId = $slug ? $categories[$slug] : null;
        $neighborhood = $hood ? $jeddah->neighborhoods()->find($neighborhoods[$hood]) : null;
        $status = ReportStatus::from($status);
        $processed = $categoryId !== null;

        $report = Report::create([
            'tracking_code' => Report::nextTrackingCode($createdAt->year),
            'user_id' => $anonymous ? null : $khaled->id,
            'category_id' => $categoryId,
            'authority_id' => $processed && $slug !== Category::NO_ISSUE
                ? Authority::responsibleFor($jeddah->id, $categoryId)?->id
                : null,
            'region_id' => $jeddah->region_id,
            'city_id' => $jeddah->id,
            'neighborhood_id' => $neighborhood?->id,
            'lat' => $this->jitter($neighborhood->lat ?? $jeddah->lat),
            'lng' => $this->jitter($neighborhood->lng ?? $jeddah->lng),
            'photo_path' => "reports/demo/{$key}.jpg",
            'description' => $description,
            'severity' => $severity,
            'ai_confidence' => $processed ? mt_rand(70, 99) / 100 : null,
            'embedding' => $processed ? $this->fakeEmbedding() : null,
            'priority_score' => $this->priority($severity, 1),
            'status' => $status,
            'resolved_at' => $status === ReportStatus::Resolved ? $createdAt->copy()->addDays(3) : null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $this->writeHistory($report, $omar);

        return $report;
    }

    /**
     * A later report of the same problem, merged into the original.
     *
     * @param  array{0: string, 1: int, 2: bool}  $row
     */
    private function createDuplicate(Report $original, array $row, Carbon $createdAt, User $khaled): void
    {
        [$originalKey, , $anonymous] = $row;

        $duplicate = Report::create([
            ...$original->only([
                'category_id', 'authority_id', 'region_id', 'city_id',
                'neighborhood_id', 'severity', 'status',
            ]),
            'tracking_code' => Report::nextTrackingCode($createdAt->year),
            'user_id' => $anonymous ? null : $khaled->id,
            'lat' => $this->jitter($original->lat, 0.0003),
            'lng' => $this->jitter($original->lng, 0.0003),
            'photo_path' => "reports/demo/{$originalKey}-dup-{$createdAt->day}.jpg",
            'ai_confidence' => mt_rand(80, 99) / 100,
            'embedding' => $this->fakeEmbedding(),
            'duplicate_of_id' => $original->id,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $duplicate->statusHistories()->create([
            'status' => ReportStatus::New,
            'note' => "دُمج مع البلاغ {$original->tracking_code}",
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        // More people reporting the same problem pushes it up the list.
        $original->increment('reporters_count');
        $original->update(['priority_score' => $this->priority($original->severity, $original->reporters_count)]);
    }

    /**
     * Simple placeholder until the real formula
     * (severity, number of reporters, distance to schools and hospitals).
     */
    private function priority(?int $severity, int $reportersCount): float
    {
        if ($severity === null) {
            return 0;
        }

        return $severity * 15 + min($reportersCount, 10) * 5;
    }

    /**
     * Status steps from "new" to the report's current status.
     */
    private function writeHistory(Report $report, User $employee): void
    {
        $steps = match ($report->status) {
            ReportStatus::New => [ReportStatus::New],
            ReportStatus::Received => [ReportStatus::New, ReportStatus::Received],
            ReportStatus::InProgress => [ReportStatus::New, ReportStatus::Received, ReportStatus::InProgress],
            ReportStatus::Resolved => [ReportStatus::New, ReportStatus::Received, ReportStatus::InProgress, ReportStatus::Resolved],
            ReportStatus::Rejected => [ReportStatus::New, ReportStatus::Received, ReportStatus::Rejected],
        };

        $notes = [
            ReportStatus::New->value => 'تم استلام البلاغ من المواطن',
            ReportStatus::Received->value => 'وصل البلاغ للجهة المختصة',
            ReportStatus::InProgress->value => 'تم إرسال فريق للموقع',
            ReportStatus::Resolved->value => 'تم إصلاح المشكلة',
            ReportStatus::Rejected->value => 'لا توجد مشكلة تستدعي التدخل',
        ];

        foreach ($steps as $i => $status) {
            $at = $report->created_at->copy()->addHours($i * 20);

            if ($status === ReportStatus::Resolved && $report->resolved_at) {
                $at = $report->resolved_at;
            }

            $report->statusHistories()->create([
                'status' => $status,
                'note' => $notes[$status->value],
                'changed_by' => $status === ReportStatus::New ? null : $employee->id, // "new" is set by the system
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }
    }

    private function jitter(float $value, float $range = 0.004): float
    {
        return round($value + (mt_rand(-1000, 1000) / 1000) * $range, 7);
    }

    /**
     * Placeholder vector; the real one will come from the image model.
     *
     * @return list<float>
     */
    private function fakeEmbedding(): array
    {
        return array_map(fn () => round(mt_rand(-1000, 1000) / 1000, 3), range(1, 8));
    }
}
