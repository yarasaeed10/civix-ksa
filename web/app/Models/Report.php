<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tracking_code', 'user_id', 'category_id', 'authority_id',
    'region_id', 'city_id', 'neighborhood_id', 'lat', 'lng',
    'photo_path', 'description', 'severity', 'ai_confidence', 'embedding',
    'priority_score', 'reporters_count', 'duplicate_of_id', 'status', 'resolved_at',
])]
class Report extends Model
{
    protected $attributes = [
        'status' => 'new',
        'priority_score' => 0,
        'reporters_count' => 1,
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'severity' => 'integer',
            'ai_confidence' => 'float',
            'embedding' => 'array',
            'priority_score' => 'float',
            'reporters_count' => 'integer',
            'status' => ReportStatus::class,
            'resolved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Report $report) {
            $report->tracking_code ??= static::nextTrackingCode();
        });
    }

    /**
     * Next code in the form CVX-2026-000123 (the counter restarts every year).
     */
    public static function nextTrackingCode(?int $year = null): string
    {
        $prefix = 'CVX-'.($year ?? now()->year).'-';

        $last = static::query()
            ->where('tracking_code', 'like', $prefix.'%')
            ->orderByDesc('tracking_code')
            ->value('tracking_code');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    public function isAnonymous(): bool
    {
        return $this->user_id === null;
    }

    /** Reports that are not merged into another report. */
    public function scopeOriginals(Builder $query): void
    {
        $query->whereNull('duplicate_of_id');
    }

    /** Reports that still need work. */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNotIn('status', [ReportStatus::Resolved, ReportStatus::Rejected]);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsTo<Authority, $this> */
    public function authority(): BelongsTo
    {
        return $this->belongsTo(Authority::class);
    }

    /** @return BelongsTo<Region, $this> */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /** @return BelongsTo<City, $this> */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /** @return BelongsTo<Neighborhood, $this> */
    public function neighborhood(): BelongsTo
    {
        return $this->belongsTo(Neighborhood::class);
    }

    /**
     * The original report this one was merged into.
     *
     * @return BelongsTo<Report, $this>
     */
    public function duplicateOf(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'duplicate_of_id');
    }

    /**
     * Reports that were merged into this one.
     *
     * @return HasMany<Report, $this>
     */
    public function duplicates(): HasMany
    {
        return $this->hasMany(Report::class, 'duplicate_of_id');
    }

    /** @return HasMany<ReportStatusHistory, $this> */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class)->oldest();
    }
}
